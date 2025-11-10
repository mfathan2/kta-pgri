<?php

namespace App\Filament\Resources\ProfileCompletes\Pages;

use App\Filament\Resources\ProfileCompletes\ProfileCompleteResource;
use App\Models\MemberProfile;
use App\Models\UserDocument;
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

class ViewProfileComplete extends ViewRecord
{
    protected static string $resource = ProfileCompleteResource::class;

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
                                ->formatStateUsing(fn (string $state): string => match ($state) {
                                    'work_data' => 'Data Pekerjaan',
                                    'personal_data' => 'Data Pribadi',
                                    default => $state,
                                })
                                ->color(fn (string $state): string => match ($state) {
                                    'work_data' => 'warning',
                                    'personal_data' => 'info',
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
        ];

        // Add Documents section - get from user_documents table
        $documentEntries = [];
        $documentTypes = [
            'foto' => 'Foto',
            'ktp' => 'File KTP',
            'ijazah' => 'File Ijazah',
            'sertifikat' => 'Sertifikat Pendidik',
        ];

        // Get all documents for this user
        $userDocuments = UserDocument::where('user_id', $this->record->user_id)
            ->get()
            ->keyBy('document_type');

        foreach ($documentTypes as $docType => $label) {
            $document = $userDocuments->get($docType);

            if ($document && ! empty($document->file_path)) {
                // File exists - show filename with view button
                $entry = TextEntry::make("document_{$docType}")
                    ->label($label)
                    ->default($document->file_name ?: basename($document->file_path))
                    ->badge()
                    ->color('success');

                // Add view action with modal
                $url = route('documents.show', [
                    'userId' => $this->record->user_id,
                    'documentType' => $docType,
                ]);

                $entry->afterContent(
                    Action::make('view_doc_'.$docType)
                        ->label('Lihat File')
                        ->icon('heroicon-o-eye')
                        ->color('primary')
                        ->modalHeading('Preview '.$label)
                        ->modalContent(view('filament.modals.document-viewer', ['url' => $url]))
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Tutup')
                );
            } else {
                // No file - show "Tidak ada berkas"
                $entry = TextEntry::make("document_{$docType}")
                    ->label($label)
                    ->default('Tidak ada berkas')
                    ->badge()
                    ->color('gray');
            }

            $documentEntries[] = $entry;
        }

        // Always add Documents section
        $infolistComponents[] = Section::make('Dokumen')
            ->schema($documentEntries)
            ->columns(1)
            ->columnSpanFull();

        // Baris 3: Member Profile (kiri) dan Work Data (kanan) - 2 kolom berdampingan
        $dataComponents = [];

        // Add Member Profile section if exists (KIRI)
        if (isset($payload['member_profile']) && is_array($payload['member_profile'])) {
            $memberProfile = $payload['member_profile'];
            // Remove fields we don't want to show
            unset($memberProfile['id'], $memberProfile['user_id'], $memberProfile['created_at'], $memberProfile['updated_at'], $memberProfile['status']);
            // Remove document fields (already shown in Documents section)
            unset($memberProfile['foto'], $memberProfile['ktp_file'], $memberProfile['ijazah_file'], $memberProfile['sertifikat_pendidik']);

            // Define field order for member profile
            $fieldOrder = [
                'gelar_depan',
                'nama_lengkap',
                'gelar_belakang',
                'nik',
                'tmp_lhr',
                'tgl_lhr',
                'jenis_kelamin',
                'agama',
                'gol_darah',
                'no_hp',
                'alamat',
                'residence_village_id',
                'residence_district_id',
                'residence_regency_id',
                'residence_province_id',
                'kode_pos',
            ];

            $memberProfileEntries = [];

            // Add fields in defined order
            foreach ($fieldOrder as $field) {
                if (isset($memberProfile[$field])) {
                    $entry = TextEntry::make("member_profile_{$field}")
                        ->label($this->formatFieldName($field))
                        ->default($this->formatValue($field, $memberProfile[$field]))
                        ->badge()
                        ->color('success');

                    $memberProfileEntries[] = $entry;
                }
            }

            // Add any remaining fields not in the order list
            foreach ($memberProfile as $field => $value) {
                if (! in_array($field, $fieldOrder)) {
                    $entry = TextEntry::make("member_profile_{$field}")
                        ->label($this->formatFieldName($field))
                        ->default($this->formatValue($field, $value))
                        ->badge()
                        ->color('success');

                    $memberProfileEntries[] = $entry;
                }
            }

            $dataComponents[] = Section::make('Data Pribadi')
                ->schema($memberProfileEntries)
                ->columnSpan(1);
        }

        // Add Work Data section if exists (KANAN)
        if (isset($payload['work_data']) && is_array($payload['work_data'])) {
            $workData = $payload['work_data'];
            // Remove fields we don't want to show
            unset($workData['id'], $workData['user_id'], $workData['created_at'], $workData['updated_at']);

            // Define field order for work data
            $workFieldOrder = [
                'nama_instansi',
                'nip',
                'nuptk',
                'status_kepegawaian',
                'pangkat_gol',
                'jabatan',
                'jenjang_mengajar',
                'mata_pelajaran',
                'pendidikan',
                'tmt_cpns',
                'work_village_id',
                'work_district_id',
                'work_regency_id',
                'work_province_id',
            ];

            $workDataEntries = [];

            // Add fields in defined order
            foreach ($workFieldOrder as $field) {
                if (isset($workData[$field])) {
                    $workDataEntries[] = TextEntry::make("work_data_{$field}")
                        ->label($this->formatFieldName($field))
                        ->default($this->formatValue($field, $workData[$field]))
                        ->badge()
                        ->color('info');
                }
            }

            // Add any remaining fields not in the order list
            foreach ($workData as $field => $value) {
                if (! in_array($field, $workFieldOrder)) {
                    $workDataEntries[] = TextEntry::make("work_data_{$field}")
                        ->label($this->formatFieldName($field))
                        ->default($this->formatValue($field, $value))
                        ->badge()
                        ->color('info');
                }
            }

            $dataComponents[] = Section::make('Data Pekerjaan')
                ->schema($workDataEntries)
                ->columnSpan(1);
        }

        // Add Grid for data sections if there are any
        if (count($dataComponents) > 0) {
            $infolistComponents[] = Grid::make(2)
                ->schema($dataComponents)
                ->columnSpanFull();
        }

        return $schema->components($infolistComponents);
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
                ->modalHeading('Setujui Profil Lengkap')
                ->modalDescription('Data profil akan disimpan ke database.')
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
                        ->placeholder('Masukkan alasan mengapa profil ditolak...')
                        ->required()
                        ->rows(4)
                        ->maxLength(1000),
                ])
                ->modalHeading('Tolak Profil Lengkap')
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

        if (is_string($payload)) {
            $payload = json_decode($payload, true);
        }

        // Handle profile_complete submission (contains both work_data and member_profile)
        if ($submission->type === 'profile_complete') {
            // Save work data if exists in payload
            if (isset($payload['work_data']) && is_array($payload['work_data'])) {
                $workData = WorkData::where('user_id', $submission->user_id)->first();

                if ($workData) {
                    $workData->update($payload['work_data']);
                } else {
                    WorkData::create(array_merge($payload['work_data'], ['user_id' => $submission->user_id]));
                }
            }

            // Save member profile if exists in payload
            if (isset($payload['member_profile']) && is_array($payload['member_profile'])) {
                $memberProfile = MemberProfile::where('user_id', $submission->user_id)->first();

                if ($memberProfile) {
                    $memberProfile->update($payload['member_profile']);
                } else {
                    MemberProfile::create(array_merge($payload['member_profile'], ['user_id' => $submission->user_id]));
                }
            }
        }

        // Update submission status
        $submission->update([
            'status' => 'approved',
            'processed_at' => now(),
        ]);

        Notification::make()
            ->title('Profil Disetujui')
            ->body('Data profil berhasil disimpan.')
            ->success()
            ->send();

        $this->redirect(ProfileCompleteResource::getUrl('index'));
    }

    protected function rejectSubmission(array $data): void
    {
        $submission = $this->record;
        $payload = $submission->payload;

        // Delete uploaded document files if exists
        if (isset($payload['member_profile']) && is_array($payload['member_profile'])) {
            $fileFields = ['foto', 'ktp_file', 'ijazah_file', 'sertifikat_pendidik'];
            foreach ($fileFields as $field) {
                if (isset($payload['member_profile'][$field]) && ! empty($payload['member_profile'][$field])) {
                    $filePath = $payload['member_profile'][$field];
                    if (Storage::disk('local')->exists($filePath)) {
                        Storage::disk('local')->delete($filePath);
                    }
                }
            }
        }

        $submission->update([
            'status' => 'rejected',
            'processed_at' => now(),
            'notes' => $data['reason'] ?? null,
        ]);

        Notification::make()
            ->title('Profil Ditolak')
            ->body('Data profil telah ditolak.')
            ->warning()
            ->send();

        $this->redirect(ProfileCompleteResource::getUrl('index'));
    }

    protected function formatValue(string $field, mixed $value): string
    {
        // Handle null or empty values
        if (is_null($value) || $value === '') {
            return '-';
        }

        // Handle file fields - just show filename
        $fileFields = ['foto', 'ktp_file', 'ijazah_file', 'sertifikat_pendidik'];
        if (in_array($field, $fileFields)) {
            return basename($value);
        }

        // Handle date fields
        $dateFields = ['tgl_lhr', 'tmt_cpns'];
        if (in_array($field, $dateFields)) {
            try {
                return \Carbon\Carbon::parse($value)->format('d-m-Y');
            } catch (\Exception $e) {
                return (string) $value;
            }
        }

        // Handle location fields - convert ID to name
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

        // Handle enum fields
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
            'gelar_depan' => 'Gelar Depan',
            'nama_lengkap' => 'Nama Lengkap',
            'gelar_belakang' => 'Gelar Belakang',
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

    protected function extractDocumentType(string $field): string
    {
        return match ($field) {
            'foto' => 'photos',
            'ktp_file' => 'ktp',
            'ijazah_file' => 'ijazah',
            'sertifikat_pendidik' => 'sertifikat',
            default => 'photos',
        };
    }
}
