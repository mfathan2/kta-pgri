<?php

namespace App\Filament\Resources\MemberProfiles;

use App\Enums\AgamaEnum;
use App\Enums\GolDarahEnum;
use App\Enums\JenisKelaminEnum;
use App\Enums\JenjangMengajarEnum;
use App\Enums\PangkatGolEnum;
use App\Enums\PendidikanEnum;
use App\Enums\StatusPegawaiEnum;
use App\Filament\Resources\MemberProfiles\Pages\CreateMemberProfile;
use App\Filament\Resources\MemberProfiles\Pages\EditMemberProfile;
use App\Filament\Resources\MemberProfiles\Pages\ListMemberProfiles;
use App\Filament\Resources\MemberProfiles\Schemas\MemberProfileForm;
use App\Filament\Resources\MemberProfiles\Tables\MemberProfilesTable;
use App\Models\District;
use App\Models\MemberProfile;
use App\Models\Province;
use App\Models\Regency;
use App\Models\User;
use App\Models\Village;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MemberProfileResource extends Resource
{
    protected static ?string $model = MemberProfile::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    public static function getNavigationLabel(): string
    {
        return 'Daftar Anggota';
    }

    protected static ?string $recordTitleAttribute = 'nama_lengkap';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return MemberProfileForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MemberProfilesTable::configure($table);
    }

    public static function getWizardSteps(): array
    {
        return [
            Step::make('Data Pribadi')
                ->schema([
                    Section::make('Informasi User')
                        ->schema([
                            Select::make('user_id')
                                ->label('User')
                                ->relationship('user', 'name', function ($query) {
                                    // Gunakan scope wilayah + belum punya MemberProfile
                                    return $query->whereDoesntHave('memberProfile')
                                                 ->forAuthenticatedUser();
                                })
                                ->searchable()
                                ->preload()
                                ->required()
                                ->getSearchResultsUsing(function (string $search) {
                                    return User::query()
                                        ->whereDoesntHave('memberProfile')
                                        ->forAuthenticatedUser()
                                        ->where(function ($q) use ($search) {
                                            $q->where('name', 'like', "%{$search}%")
                                              ->orWhere('email', 'like', "%{$search}%");
                                        })
                                        ->limit(50)
                                        ->pluck('name', 'id');
                                })
                                ->getOptionLabelUsing(fn ($value): ?string => User::find($value)?->name)
                                ->disabled(fn ($context) => $context === 'edit')
                                ->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->hidden(fn ($context) => $context === 'edit'),

                    Section::make('Data Diri')
                        ->schema([
                            TextInput::make('gelar_depan')
                                ->label('Gelar Depan')
                                ->maxLength(50)
                                ->columnSpan(1),
                            TextInput::make('nama_lengkap')
                                ->label('Nama Lengkap')
                                ->required()
                                ->maxLength(255)
                                ->columnSpan(2),
                            TextInput::make('gelar_belakang')
                                ->label('Gelar Belakang')
                                ->maxLength(50)
                                ->columnSpan(1),
                            TextInput::make('nik')
                                ->label('NIK')
                                ->maxLength(16)
                                ->length(16)
                                ->numeric(),
                            TextInput::make('tmp_lhr')
                                ->label('Tempat Lahir')
                                ->maxLength(100),
                            DatePicker::make('tgl_lhr')
                                ->label('Tanggal Lahir')
                                ->native(false)
                                ->displayFormat('d/m/Y'),
                            Select::make('jenis_kelamin')
                                ->label('Jenis Kelamin')
                                ->options(JenisKelaminEnum::class)
                                ->required(),
                            Select::make('agama')
                                ->label('Agama')
                                ->options(AgamaEnum::class)
                                ->required(),
                            Select::make('gol_darah')
                                ->label('Golongan Darah')
                                ->options(GolDarahEnum::class),
                            TextInput::make('no_hp')
                                ->label('No. HP')
                                ->tel()
                                ->maxLength(15),
                        ])
                        ->columns(4),

                    Section::make('Alamat')
                        ->schema([
                            TextInput::make('alamat')
                                ->label('Alamat Lengkap')
                                ->maxLength(255)
                                ->columnSpan(3),
                            TextInput::make('kode_pos')
                                ->label('Kode Pos')
                                ->maxLength(10)
                                ->columnSpan(1),
                            Select::make('residence_province_id')
                                ->label('Provinsi')
                                ->options(Province::pluck('name', 'id'))
                                ->searchable()
                                ->preload()
                                ->live()
                                ->afterStateUpdated(fn ($set) => $set('residence_regency_id', null)),
                            Select::make('residence_regency_id')
                                ->label('Kabupaten/Kota')
                                ->options(fn ($get) => Regency::where('province_id', $get('residence_province_id'))->pluck('name', 'id'))
                                ->searchable()
                                ->preload()
                                ->live()
                                ->afterStateUpdated(fn ($set) => $set('residence_district_id', null)),
                            Select::make('residence_district_id')
                                ->label('Kecamatan')
                                ->options(fn ($get) => District::where('regency_id', $get('residence_regency_id'))->pluck('name', 'id'))
                                ->searchable()
                                ->preload()
                                ->live()
                                ->afterStateUpdated(fn ($set) => $set('residence_village_id', null)),
                            Select::make('residence_village_id')
                                ->label('Desa/Kelurahan')
                                ->options(fn ($get) => Village::where('district_id', $get('residence_district_id'))->pluck('name', 'id'))
                                ->searchable()
                                ->preload(),
                        ])
                        ->columns(4),
                ])
                ->icon('heroicon-o-user'),

            Step::make('Data Kerja')
                ->schema([
                    Section::make('Informasi Kepegawaian')
                        ->schema([
                            TextInput::make('workData.nip')
                                ->label('NIP')
                                ->maxLength(20),
                            TextInput::make('workData.nuptk')
                                ->label('NUPTK')
                                ->maxLength(20),
                            Select::make('workData.pangkat_gol')
                                ->label('Pangkat/Golongan')
                                ->options(PangkatGolEnum::class),
                            TextInput::make('workData.jabatan')
                                ->label('Jabatan')
                                ->maxLength(100),
                            Select::make('workData.status_kepegawaian')
                                ->label('Status Kepegawaian')
                                ->options(StatusPegawaiEnum::class)
                                ->searchable(),
                            TextInput::make('workData.nama_instansi')
                                ->label('Nama Instansi/Sekolah')
                                ->maxLength(255),
                            DatePicker::make('workData.tmt_cpns')
                                ->label('TMT CPNS')
                                ->native(false)
                                ->displayFormat('d/m/Y'),
                        ])
                        ->columns(3),

                    Section::make('Data Pendidikan & Tugas Mengajar')
                        ->schema([
                            Select::make('workData.jenjang_mengajar')
                                ->label('Jenjang Mengajar')
                                ->options(JenjangMengajarEnum::class)
                                ->searchable(),
                            TextInput::make('workData.mata_pelajaran')
                                ->label('Mata Pelajaran')
                                ->maxLength(100),
                            TextInput::make('workData.sertifikat_pendidik')
                                ->label('Sertifikat Pendidik')
                                ->maxLength(50),
                            Select::make('workData.pendidikan')
                                ->label('Pendidikan Terakhir')
                                ->options(PendidikanEnum::class)
                                ->searchable(),
                        ])
                        ->columns(4),

                    Section::make('Lokasi Tugas')
                        ->schema([
                            Select::make('workData.work_province_id')
                                ->label('Provinsi Tugas')
                                ->options(Province::pluck('name', 'id'))
                                ->searchable()
                                ->preload()
                                ->live()
                                ->afterStateUpdated(fn ($set) => $set('workData.work_regency_id', null)),
                            Select::make('workData.work_regency_id')
                                ->label('Kabupaten/Kota Tugas')
                                ->options(fn ($get) => Regency::where('province_id', $get('workData.work_province_id'))->pluck('name', 'id'))
                                ->searchable()
                                ->preload()
                                ->live()
                                ->afterStateUpdated(fn ($set) => $set('workData.work_district_id', null)),
                            Select::make('workData.work_district_id')
                                ->label('Kecamatan Tugas')
                                ->options(fn ($get) => District::where('regency_id', $get('workData.work_regency_id'))->pluck('name', 'id'))
                                ->searchable()
                                ->preload()
                                ->live()
                                ->afterStateUpdated(fn ($set) => $set('workData.work_village_id', null)),
                            Select::make('workData.work_village_id')
                                ->label('Desa/Kelurahan Tugas')
                                ->options(fn ($get) => Village::where('district_id', $get('workData.work_district_id'))->pluck('name', 'id'))
                                ->searchable()
                                ->preload(),
                            TextInput::make('workData.alamat')
                                ->label('Alamat Lengkap Tempat Tugas')
                                ->maxLength(255)
                                ->columnSpanFull(),
                        ])
                        ->columns(4),
                ])
                ->icon('heroicon-o-briefcase'),

            Step::make('Dokumen')
                ->schema([
                    Section::make('Upload Dokumen')
                        ->description('Upload dokumen yang diperlukan untuk verifikasi')
                        ->schema([
                            FileUpload::make('documents.foto')
                                ->label('Foto Profile')
                                ->image()
                                ->imageEditor()
                                ->maxSize(2048)
                                ->directory('user-documents/foto')
                                ->visibility('private')
                                ->helperText('Format: JPG, PNG, max 2MB'),
                            FileUpload::make('documents.ktp')
                                ->label('KTP')
                                ->acceptedFileTypes(['image/*', 'application/pdf'])
                                ->maxSize(2048)
                                ->directory('user-documents/ktp')
                                ->visibility('private')
                                ->helperText('Format: JPG, PNG, PDF, max 2MB'),
                            FileUpload::make('documents.ijazah')
                                ->label('Ijazah Terakhir')
                                ->acceptedFileTypes(['image/*', 'application/pdf'])
                                ->maxSize(5120)
                                ->directory('user-documents/ijazah')
                                ->visibility('private')
                                ->helperText('Format: JPG, PNG, PDF, max 5MB'),
                            FileUpload::make('documents.sertifikat_pendidik')
                                ->label('Sertifikat Pendidik')
                                ->acceptedFileTypes(['image/*', 'application/pdf'])
                                ->maxSize(5120)
                                ->directory('user-documents/sertifikat')
                                ->visibility('private')
                                ->helperText('Format: JPG, PNG, PDF, max 5MB (Opsional)'),
                        ])
                        ->columns(2),
                ])
                ->icon('heroicon-o-document-text'),
        ];
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMemberProfiles::route('/'),
            'create' => CreateMemberProfile::route('/create'),
            'edit' => EditMemberProfile::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->with(['user', 'workData']) // Eager load relasi untuk hindari N+1
            ->forAuthenticatedUser();
    }
}
