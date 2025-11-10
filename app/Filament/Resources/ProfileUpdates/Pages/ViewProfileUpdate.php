<?php

namespace App\Filament\Resources\ProfileUpdates\Pages;

use App\Filament\Resources\ProfileUpdates\ProfileUpdateResource;
use App\Models\MemberProfile;
use App\Models\WorkData;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;

class ViewProfileUpdate extends ViewRecord
{
    protected static string $resource = ProfileUpdateResource::class;

    public function infolist(Schema $schema): Schema
    {
        $payload = $this->record->payload;

        if (is_string($payload)) {
            $payload = json_decode($payload, true);
        }

        if (! is_array($payload)) {
            $payload = [];
        }

        $infolistComponents = [
            // Baris 1: Informasi Pengajuan (1 kolom penuh)
            Section::make('Informasi Pengajuan')
                ->schema([
                    Grid::make(2)
                        ->schema([
                            TextEntry::make('submitter.name')
                                ->label('Nama User'),

                            TextEntry::make('memberProfile.nama_lengkap')
                                ->label('Nama Lengkap'),

                            TextEntry::make('data')
                                ->label('Jenis Data')
                                ->badge()
                                ->formatStateUsing(fn ($state): string => match ($state) {
                                    'work_data' => 'Data Pekerjaan',
                                    'personal_data' => 'Data Pribadi',
                                    'documents' => 'Dokumen',
                                    default => $state ?? '-',
                                })
                                ->color(fn ($state): string => match ($state) {
                                    'work_data' => 'warning',
                                    'personal_data' => 'info',
                                    'documents' => 'success',
                                    default => 'gray',
                                }),

                            TextEntry::make('status')
                                ->label('Status')
                                ->badge()
                                ->formatStateUsing(fn (string $state): string => match ($state) {
                                    'pending' => 'Menunggu',
                                    'approved' => 'Disetujui',
                                    'rejected' => 'Ditolak',
                                    default => $state,
                                })
                                ->color(fn (string $state): string => match ($state) {
                                    'pending' => 'warning',
                                    'approved' => 'success',
                                    'rejected' => 'danger',
                                    default => 'gray',
                                }),

                            TextEntry::make('submitted_at')
                                ->label('Tanggal Submit')
                                ->dateTime('d M Y H:i'),

                            TextEntry::make('processed_at')
                                ->label('Tanggal Diproses')
                                ->dateTime('d M Y H:i')
                                ->placeholder('-')
                                ->visible(fn () => $this->record->processed_at !== null),

                            TextEntry::make('notes')
                                ->label('Alasan Penolakan')
                                ->placeholder('-')
                                ->columnSpanFull()
                                ->color('danger')
                                ->visible(fn () => $this->record->status === 'rejected' && $this->record->notes),
                        ]),
                ])
                ->columnSpanFull(),

            // Baris 2: Perubahan Data
            Section::make('Perubahan Data')
                ->description('Data lama vs Data baru yang diajukan')
                ->schema($this->buildChangesSchema($payload))
                ->columnSpanFull(),
        ];

        return $schema->components($infolistComponents);
    }

    protected function buildChangesSchema(array $payload): array
    {
        $components = [];

        foreach ($payload as $field => $changes) {
            // Check if changes is array and has 'old' and 'new' keys (allow null values)
            if (! is_array($changes) || ! array_key_exists('old', $changes) || ! array_key_exists('new', $changes)) {
                continue;
            }

            $fieldLabel = $this->formatFieldName($field);
            $oldValue = $this->formatValue($field, $changes['old']);
            $newValue = $this->formatValue($field, $changes['new']);

            // Check if this is a file field
            $fileFields = ['foto', 'ktp_file', 'ijazah_file'];
            $isFileField = in_array($field, $fileFields);

            // For document fields, only show new file with preview button
            if ($isFileField) {
                $newEntry = TextEntry::make("dummy_new_{$field}")
                    ->label($fieldLabel)
                    ->placeholder('-')
                    ->badge()
                    ->color('success')
                    ->default($newValue);

                if (! empty($changes['new'])) {
                    // Extract type and filename for protected route
                    $type = $this->extractDocumentType($field);
                    $filename = basename($changes['new']);
                    $newUrl = route('documents.view', ['type' => $type, 'filename' => $filename]);

                    $newEntry->afterContent(
                        Action::make('viewNew'.$field)
                            ->label('Lihat File')
                            ->icon('heroicon-o-eye')
                            ->color('primary')
                            ->modalHeading('Preview '.$fieldLabel)
                            ->modalContent(view('filament.modals.document-viewer', ['url' => $newUrl]))
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel('Tutup')
                    );
                }

                // Single column for document fields
                $components[] = $newEntry;
            } else {
                // For non-file fields, show old vs new comparison
                $oldEntry = TextEntry::make("dummy_old_{$field}")
                    ->label("{$fieldLabel} (Lama)")
                    ->placeholder('-')
                    ->badge()
                    ->color('danger')
                    ->default($oldValue);

                $newEntry = TextEntry::make("dummy_new_{$field}")
                    ->label("{$fieldLabel} (Baru)")
                    ->placeholder('-')
                    ->badge()
                    ->color('success')
                    ->default($newValue);

                $components[] = Grid::make(2)
                    ->schema([
                        $oldEntry,
                        $newEntry,
                    ]);
            }
        }

        if (empty($components)) {
            $components[] = TextEntry::make('empty')
                ->label('')
                ->default('Tidak ada perubahan data')
                ->extraAttributes(['class' => 'text-gray-500']);
        }

        return $components;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('approve')
                ->label('Setujui')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(fn () => $this->record->status === 'pending')
                ->requiresConfirmation()
                ->modalHeading('Setujui Perubahan Data')
                ->modalDescription('Data akan diperbarui sesuai dengan perubahan yang diajukan.')
                ->action(function () {
                    $this->approveSubmission();
                }),

            Action::make('reject')
                ->label('Tolak')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn () => $this->record->status === 'pending')
                ->form([
                    Forms\Components\Textarea::make('reason')
                        ->label('Alasan Penolakan')
                        ->placeholder('Masukkan alasan mengapa perubahan ditolak...')
                        ->required()
                        ->rows(4)
                        ->maxLength(1000),
                ])
                ->modalHeading('Tolak Perubahan Data')
                ->modalDescription('Silakan masukkan alasan penolakan.')
                ->modalSubmitActionLabel('Tolak')
                ->action(function (array $data) {
                    $this->rejectSubmission($data);
                }),
        ];
    }

    protected function approveSubmission(): void
    {
        $submission = $this->record;
        $payload = $submission->payload;

        // Update the actual data table
        if ($submission->data === 'work_data') {
            $workData = WorkData::where('user_id', $submission->user_id)->first();

            if ($workData) {
                $updateData = [];
                foreach ($payload as $field => $changes) {
                    $updateData[$field] = $changes['new'];
                }
                $workData->update($updateData);
            }
        } elseif ($submission->data === 'personal_data') {
            $memberProfile = MemberProfile::where('user_id', $submission->user_id)->first();

            if ($memberProfile) {
                $updateData = [];
                foreach ($payload as $field => $changes) {
                    $updateData[$field] = $changes['new'];
                }
                $memberProfile->update($updateData);
            }
        } elseif ($submission->data === 'documents') {
            $memberProfile = MemberProfile::where('user_id', $submission->user_id)->first();

            if ($memberProfile) {
                $updateData = [];
                foreach ($payload as $field => $changes) {
                    // Delete old file if exists (before updating with new path)
                    $oldFile = $memberProfile->{$field};
                    if ($oldFile && Storage::disk('local')->exists($oldFile)) {
                        Storage::disk('local')->delete($oldFile);
                    }

                    // For documents, 'new' contains the file path
                    $updateData[$field] = $changes['new'];
                }
                $memberProfile->update($updateData);
            }
        }

        // Update submission status
        $submission->update([
            'status' => 'approved',
            'processed_at' => now(),
        ]);

        Notification::make()
            ->title('Perubahan Disetujui')
            ->body('Data berhasil diperbarui.')
            ->success()
            ->send();

        $this->redirect(ProfileUpdateResource::getUrl('index'));
    }

    protected function rejectSubmission(array $data): void
    {
        $submission = $this->record;

        // If this is a document submission, delete the uploaded files
        if ($submission->data === 'documents') {
            $payload = $submission->payload;
            foreach ($payload as $field => $changes) {
                // Delete the new file that was uploaded
                if (! empty($changes['new']) && Storage::disk('local')->exists($changes['new'])) {
                    Storage::disk('local')->delete($changes['new']);
                }
            }
        }

        $submission->update([
            'status' => 'rejected',
            'processed_at' => now(),
            'notes' => $data['reason'] ?? null,
        ]);

        Notification::make()
            ->title('Perubahan Ditolak')
            ->body('Perubahan data telah ditolak.')
            ->warning()
            ->send();

        $this->redirect(ProfileUpdateResource::getUrl('index'));
    }

    protected function formatValue(string $field, mixed $value): string
    {
        // Handle null or empty values
        if (is_null($value) || $value === '') {
            return '-';
        }

        // Handle arrays (e.g., for file uploads)
        if (is_array($value)) {
            return json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }

        // Handle file/document fields - extract filename from path
        $fileFields = ['foto', 'ktp_file', 'ijazah_file'];
        if (in_array($field, $fileFields)) {
            // Extract filename from path (e.g., "documents/photos/abc.jpg" -> "abc.jpg")
            $filename = basename($value);

            return $filename;
        }

        // Handle date fields - format as dd-mm-yyyy
        $dateFields = ['tgl_lhr', 'tmt_cpns', 'created_at', 'updated_at'];
        if (in_array($field, $dateFields)) {
            try {
                // Try to parse the date
                $date = \Carbon\Carbon::parse($value);

                return $date->format('d-m-Y');
            } catch (\Exception $e) {
                // If parsing fails, return original value
                return (string) $value;
            }
        }

        // Handle location fields - get name from ID
        $locationFields = [
            'work_province_id' => \App\Models\Province::class,
            'work_regency_id' => \App\Models\Regency::class,
            'work_district_id' => \App\Models\District::class,
            'work_village_id' => \App\Models\Village::class,
            'residence_province_id' => \App\Models\Province::class,
            'residence_regency_id' => \App\Models\Regency::class,
            'residence_district_id' => \App\Models\District::class,
            'residence_village_id' => \App\Models\Village::class,
        ];

        if (isset($locationFields[$field])) {
            $model = $locationFields[$field];
            $location = $model::find($value);

            return $location ? $location->name : (string) $value;
        }

        // Handle enum fields - convert to readable format
        $enumFields = [
            'jenis_kelamin' => ['L' => 'Laki-laki', 'P' => 'Perempuan'],
            'agama' => [
                'islam' => 'Islam',
                'kristen' => 'Kristen',
                'katolik' => 'Katolik',
                'hindu' => 'Hindu',
                'buddha' => 'Buddha',
                'konghucu' => 'Konghucu',
            ],
            'gol_darah' => ['A' => 'A', 'B' => 'B', 'AB' => 'AB', 'O' => 'O'],
        ];

        if (isset($enumFields[$field][$value])) {
            return $enumFields[$field][$value];
        }

        // Return as string
        return (string) $value;
    }

    protected function formatFieldName(string $field): string
    {
        $labels = [
            'nama_instansi' => 'Nama Instansi',
            'nip' => 'NIP',
            'nuptk' => 'NUPTK',
            'status_kepegawaian' => 'Status Kepegawaian',
            'pangkat_gol' => 'Pangkat/Golongan',
            'jabatan' => 'Jabatan',
            'jenjang_mengajar' => 'Jenjang Mengajar',
            'mata_pelajaran' => 'Mata Pelajaran',
            'sertifikat_pendidik' => 'Sertifikat Pendidik',
            'pendidikan' => 'Pendidikan Terakhir',
            'tmt_cpns' => 'TMT CPNS',
            'work_province_id' => 'Provinsi Tugas',
            'work_regency_id' => 'Kabupaten Tugas',
            'work_district_id' => 'Kecamatan Tugas',
            'work_village_id' => 'Desa Tugas',
            'alamat' => 'Alamat',
            'nama_lengkap' => 'Nama Lengkap',
            'nik' => 'NIK',
            'tmp_lhr' => 'Tempat Lahir',
            'tgl_lhr' => 'Tanggal Lahir',
            'jenis_kelamin' => 'Jenis Kelamin',
            'agama' => 'Agama',
            'gol_darah' => 'Golongan Darah',
            'no_hp' => 'No HP',
            'kode_pos' => 'Kode Pos',
            'residence_province_id' => 'Provinsi',
            'residence_regency_id' => 'Kabupaten',
            'residence_district_id' => 'Kecamatan',
            'residence_village_id' => 'Desa',
            'foto' => 'Foto',
            'ktp_file' => 'File KTP',
            'ijazah_file' => 'File Ijazah',
        ];

        return $labels[$field] ?? ucwords(str_replace('_', ' ', $field));
    }

    /**
     * Extract document type from field name for route parameter
     *
     * @param  string  $field  Field name (foto, ktp_file, ijazah_file)
     * @return string Document type (photos, ktp, ijazah)
     */
    protected function extractDocumentType(string $field): string
    {
        return match ($field) {
            'foto' => 'photos',
            'ktp_file' => 'ktp',
            'ijazah_file' => 'ijazah',
            default => 'photos',
        };
    }
}
