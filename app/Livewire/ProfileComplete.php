<?php

namespace App\Livewire;

use App\Enums\AgamaEnum;
use App\Enums\GolDarahEnum;
use App\Enums\JenisKelaminEnum;
use App\Enums\JenjangMengajarEnum;
use App\Enums\PangkatGolEnum;
use App\Enums\PendidikanEnum;
use App\Enums\SertifikatPendidikEnum;
use App\Enums\StatusPegawaiEnum;
use App\Helpers\ImageHelper;
use App\Models\District;
use App\Models\MemberProfile;
use App\Models\ProfileSubmission;
use App\Models\Province;
use App\Models\Regency;
use App\Models\UserDocument;
use App\Models\Village;
use App\Models\WorkData;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProfileComplete extends Component
{
    use WithFileUploads;

    public $currentStep = 1;

    public $totalSteps = 3;

    public $nama_lengkap = '';

    public $gelar_depan = '';

    public $gelar_belakang = '';

    public $nik = '';

    public $tmp_lhr = '';

    public $tgl_lhr = '';

    public $jenis_kelamin;

    public $agama;

    public $gol_darah = '';

    public $alamat = '';

    public $kode_pos = '';

    public $no_hp = '';

    public $residence_province_id = null;

    public $residence_regency_id = null;

    public $residence_district_id = null;

    public $residence_village_id = null;

    public $nama_instansi = '';

    public $nip = '';

    public $nuptk = '';

    public $status_pegawai;

    public $pangkat_gol = '';

    public $jabatan = '';

    public $unit_kerja = '';

    public $jenjang_mengajar;

    public $mata_pelajaran = '';

    public $sertifikat_pendidik;

    public $pendidikan;

    public $tmt_cpns = '';

    public $work_province_id = null;

    public $work_regency_id = null;

    public $work_district_id = null;

    public $work_village_id = null;

    public $work_alamat = '';

    public $foto;

    public $ktp_file;

    public $ijazah_file;

    public $sertifikat_pendidik_file;

    public $provinces = [];

    public $regencies = [];

    public $districts = [];

    public $villages = [];

    public $work_regencies = [];

    public $work_districts = [];

    public $work_villages = [];

    public function mount(): void
    {
        $user = Auth::user();
        $member = $user->memberProfile;
        $this->provinces = Province::all();

        if ($member) {
            $this->populateFromMember($member);
        }

        $this->jenis_kelamin = $this->jenis_kelamin ?? JenisKelaminEnum::LAKI_LAKI->value;
        $this->agama = $this->agama ?? AgamaEnum::ISLAM->value;
        $this->status_pegawai = $this->status_pegawai ?? StatusPegawaiEnum::PNS->value;
        $this->jenjang_mengajar = $this->jenjang_mengajar ?? JenjangMengajarEnum::SD_MI->value;
        $this->sertifikat_pendidik = $this->sertifikat_pendidik ?? SertifikatPendidikEnum::BELUM->value;
        $this->pendidikan = $this->pendidikan ?? PendidikanEnum::S1->value;
    }

    protected function populateFromMember(MemberProfile $member): void
    {
        $this->nama_lengkap = $member->nama_lengkap ?? '';
        $this->gelar_depan = $member->gelar_depan ?? '';
        $this->gelar_belakang = $member->gelar_belakang ?? '';
        $this->nik = $member->nik ?? '';
        $this->tmp_lhr = $member->tmp_lhr ?? '';
        $this->tgl_lhr = $member->tgl_lhr ? date('Y-m-d', strtotime($member->tgl_lhr)) : '';
        $this->jenis_kelamin = $member->jenis_kelamin;
        $this->agama = $member->agama;
        $this->gol_darah = $member->gol_darah ?? '';
        $this->alamat = $member->alamat ?? '';
        $this->kode_pos = $member->kode_pos ?? '';
        $this->no_hp = $member->no_hp ?? '';
        $this->residence_province_id = $member->residence_province_id;
        $this->residence_regency_id = $member->residence_regency_id;
        $this->residence_district_id = $member->residence_district_id;
        $this->residence_village_id = $member->residence_village_id;
        if ($this->residence_province_id) {
            $this->regencies = Regency::where('province_id', $this->residence_province_id)->get();
        }
        if ($this->residence_regency_id) {
            $this->districts = District::where('regency_id', $this->residence_regency_id)->get();
        }
        if ($this->residence_district_id) {
            $this->villages = Village::where('district_id', $this->residence_district_id)->get();
        }
        $workData = $member->workData;
        if ($workData) {
            $this->nama_instansi = $workData->nama_instansi ?? '';
            $this->nip = $workData->nip ?? '';
            $this->nuptk = $workData->nuptk ?? '';
            $this->pangkat_gol = $workData->pangkat_gol ?? '';
            $this->jabatan = $workData->jabatan ?? '';
            $this->unit_kerja = $workData->unit_kerja ?? '';
            $this->jenjang_mengajar = $workData->jenjang_mengajar;
            $this->mata_pelajaran = $workData->mata_pelajaran ?? '';
            $this->sertifikat_pendidik = $workData->sertifikat_pendidik;
            $this->pendidikan = $workData->pendidikan;
            $this->tmt_cpns = $workData->tmt_cpns ? date('Y-m-d', strtotime($workData->tmt_cpns)) : '';
            $this->work_province_id = $workData->work_province_id;
            $this->work_regency_id = $workData->work_regency_id;
            $this->work_district_id = $workData->work_district_id;
            $this->work_village_id = $workData->work_village_id;
            $this->work_alamat = $workData->alamat ?? '';
            if ($this->work_province_id) {
                $this->work_regencies = Regency::where('province_id', $this->work_province_id)->get();
            }
            if ($this->work_regency_id) {
                $this->work_districts = District::where('regency_id', $this->work_regency_id)->get();
            }
            if ($this->work_district_id) {
                $this->work_villages = Village::where('district_id', $this->work_district_id)->get();
            }
        }
    }

    public function updatedResidenceProvinceId($value): void
    {
        $this->regencies = Regency::where('province_id', $value)->get();
        $this->residence_regency_id = null;
        $this->districts = [];
        $this->residence_district_id = null;
        $this->villages = [];
        $this->residence_village_id = null;
    }

    public function updatedResidenceRegencyId($value): void
    {
        $this->districts = District::where('regency_id', $value)->get();
        $this->residence_district_id = null;
        $this->villages = [];
        $this->residence_village_id = null;
    }

    public function updatedResidenceDistrictId($value): void
    {
        $this->villages = Village::where('district_id', $value)->get();
        $this->residence_village_id = null;
    }

    public function updatedWorkProvinceId($value): void
    {
        $this->work_regencies = Regency::where('province_id', $value)->get();
        $this->work_regency_id = null;
        $this->work_districts = [];
        $this->work_district_id = null;
        $this->work_villages = [];
        $this->work_village_id = null;
    }

    public function updatedWorkRegencyId($value): void
    {
        $this->work_districts = District::where('regency_id', $value)->get();
        $this->work_district_id = null;
        $this->work_villages = [];
        $this->work_village_id = null;
    }

    public function updatedWorkDistrictId($value): void
    {
        $this->work_villages = Village::where('district_id', $value)->get();
        $this->work_village_id = null;
    }

    public function nextStep(): void
    {
        $this->validateCurrentStep();
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function previousStep(): void
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    protected function validateCurrentStep(): void
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'nama_lengkap' => 'required|string|max:255',
                'nik' => 'required|numeric|digits:16',
                'tmp_lhr' => 'required|string|max:255',
                'tgl_lhr' => 'required|date',
                'jenis_kelamin' => 'required',
                'agama' => 'required',
                'alamat' => 'required|string',
                'no_hp' => 'required|string|max:20',
                'residence_province_id' => 'nullable|exists:ref_wilayah_provinces,id',
                'residence_regency_id' => 'nullable|exists:ref_wilayah_regencies,id',
                'residence_district_id' => 'nullable|exists:ref_wilayah_districts,id',
                'residence_village_id' => 'nullable|exists:ref_wilayah_villages,id',
            ]);
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'nama_instansi' => 'required|string|max:255',
                'jenjang_mengajar' => 'required',
                'pendidikan' => 'required',
                'work_province_id' => 'nullable|exists:ref_wilayah_provinces,id',
                'work_regency_id' => 'nullable|exists:ref_wilayah_regencies,id',
                'work_district_id' => 'nullable|exists:ref_wilayah_districts,id',
                'work_village_id' => 'nullable|exists:ref_wilayah_villages,id',
            ]);
        } elseif ($this->currentStep === 3) {
            // Check if documents already exist (for resubmission)
            $user = Auth::user();
            $existingFoto = UserDocument::where('user_id', $user->id)->where('document_type', 'foto')->exists();
            $existingKtp = UserDocument::where('user_id', $user->id)->where('document_type', 'ktp')->exists();

            $this->validate([
                'foto' => ($existingFoto ? 'nullable' : 'required').'|image|max:2048',
                'ktp_file' => ($existingKtp ? 'nullable' : 'required').'|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'ijazah_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'sertifikat_pendidik_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            ]);
        }
    }

    /**
     * Submit profile data for verification
     *
     * Creates ProfileSubmission with:
     * - type: 'profile_complete' (for initial profile completion)
     * - data: Additional metadata like resubmission status
     * - payload: Full member_profile and work_data arrays
     *
     * Note: For dashboard updates, use type 'profile_update' with changed data in 'data' field
     */
    public function submit(): void
    {
        Log::info('ProfileComplete submit() called', ['user_id' => Auth::id(), 'currentStep' => $this->currentStep]);
        $this->validateCurrentStep();
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $memberProfile = MemberProfile::updateOrCreate(['user_id' => $user->id], [
                'nama_lengkap' => $this->nama_lengkap,
                'gelar_depan' => $this->gelar_depan,
                'gelar_belakang' => $this->gelar_belakang,
                'nik' => $this->nik,
                'tmp_lhr' => $this->tmp_lhr,
                'tgl_lhr' => $this->tgl_lhr,
                'jenis_kelamin' => $this->jenis_kelamin,
                'agama' => $this->agama,
                'gol_darah' => $this->gol_darah,
                'alamat' => $this->alamat,
                'kode_pos' => $this->kode_pos,
                'no_hp' => $this->no_hp,
                'residence_province_id' => $this->residence_province_id,
                'residence_regency_id' => $this->residence_regency_id,
                'residence_district_id' => $this->residence_district_id,
                'residence_village_id' => $this->residence_village_id,
                'status' => 'pending',
            ]);

            $workData = WorkData::updateOrCreate(['user_id' => $user->id], [
                'nama_instansi' => $this->nama_instansi,
                'nip' => $this->nip,
                'nuptk' => $this->nuptk,
                'pangkat_gol' => $this->pangkat_gol,
                'jabatan' => $this->jabatan,
                'unit_kerja' => $this->unit_kerja,
                'jenjang_mengajar' => $this->jenjang_mengajar,
                'mata_pelajaran' => $this->mata_pelajaran,
                'sertifikat_pendidik' => $this->sertifikat_pendidik,
                'pendidikan' => $this->pendidikan,
                'tmt_cpns' => $this->tmt_cpns ?: null,
                'work_province_id' => $this->work_province_id,
                'work_regency_id' => $this->work_regency_id,
                'work_district_id' => $this->work_district_id,
                'work_village_id' => $this->work_village_id,
                'alamat' => $this->work_alamat,
            ]);

            // Store uploaded documents to user_documents table
            // Delete old files if resubmitting (status rejected)
            if ($this->foto) {
                // Get old document to delete file
                $oldDoc = UserDocument::where('user_id', $user->id)
                    ->where('document_type', 'foto')
                    ->first();

                if ($oldDoc && $oldDoc->file_path) {
                    // Delete old private file
                    Storage::disk('local')->delete($oldDoc->file_path);
                }

                // Delete old public foto if exists
                if ($memberProfile->foto) {
                    Storage::disk('public')->delete($memberProfile->foto);
                }

                // Store in local (private) disk for security
                $fotoPath = $this->foto->store('documents/photos');

                // Compress and create a copy in public disk for profile header
                $publicFileName = ImageHelper::compressImage($this->foto->getRealPath());
                $memberProfile->update(['foto' => $publicFileName]);

                UserDocument::updateOrCreate(
                    ['user_id' => $user->id, 'document_type' => 'foto'],
                    [
                        'file_path' => $fotoPath,
                        'file_name' => $this->foto->getClientOriginalName(),
                        'status' => 'pending',
                        'uploaded_at' => now(),
                    ]
                );
            }
            if ($this->ktp_file) {
                // Get old document to delete file
                $oldDoc = UserDocument::where('user_id', $user->id)
                    ->where('document_type', 'ktp')
                    ->first();

                if ($oldDoc && $oldDoc->file_path) {
                    // Delete old file from storage
                    Storage::disk('local')->delete($oldDoc->file_path);
                }

                // Store in local (private) disk for security
                $ktpPath = $this->ktp_file->store('documents/ktp');
                UserDocument::updateOrCreate(
                    ['user_id' => $user->id, 'document_type' => 'ktp'],
                    [
                        'file_path' => $ktpPath,
                        'file_name' => $this->ktp_file->getClientOriginalName(),
                        'status' => 'pending',
                        'uploaded_at' => now(),
                    ]
                );
            }
            if ($this->ijazah_file) {
                // Get old document to delete file
                $oldDoc = UserDocument::where('user_id', $user->id)
                    ->where('document_type', 'ijazah')
                    ->first();

                if ($oldDoc && $oldDoc->file_path) {
                    // Delete old file from storage
                    Storage::disk('local')->delete($oldDoc->file_path);
                }

                // Store in local (private) disk for security
                $ijazahPath = $this->ijazah_file->store('documents/ijazah');
                UserDocument::updateOrCreate(
                    ['user_id' => $user->id, 'document_type' => 'ijazah'],
                    [
                        'file_path' => $ijazahPath,
                        'file_name' => $this->ijazah_file->getClientOriginalName(),
                        'status' => 'pending',
                        'uploaded_at' => now(),
                    ]
                );
            }
            if ($this->sertifikat_pendidik_file) {
                // Get old document to delete file
                $oldDoc = UserDocument::where('user_id', $user->id)
                    ->where('document_type', 'sertifikat_pendidik')
                    ->first();

                if ($oldDoc && $oldDoc->file_path) {
                    // Delete old file from storage
                    Storage::disk('local')->delete($oldDoc->file_path);
                }

                // Store in local (private) disk for security
                $sertifikatPath = $this->sertifikat_pendidik_file->store('documents/sertifikat');
                UserDocument::updateOrCreate(
                    ['user_id' => $user->id, 'document_type' => 'sertifikat_pendidik'],
                    [
                        'file_path' => $sertifikatPath,
                        'file_name' => $this->sertifikat_pendidik_file->getClientOriginalName(),
                        'status' => 'pending',
                        'uploaded_at' => now(),
                    ]
                );
            }            // Delete old pending/rejected submissions before creating new one
            ProfileSubmission::where('user_id', $user->id)
                ->where('type', 'profile_complete')
                ->whereIn('status', ['pending', 'rejected'])
                ->delete();

            // Create new submission
            // Note: type = 'profile_complete' should have data = null
            // because payload contains both work_data and member_profile
            ProfileSubmission::create([
                'member_profile_id' => $memberProfile->id,
                'user_id' => $user->id,
                'type' => 'profile_complete',
                'data' => null, // profile_complete tidak menggunakan field data
                'payload' => [
                    'member_profile' => $memberProfile->toArray(),
                    'work_data' => $workData->toArray(),
                ],
                'status' => 'pending',
                'submitted_at' => now(),
            ]);
            DB::commit();
            session()->flash('success', 'Data profil berhasil dikirim untuk verifikasi!');
            $this->redirect(route('profile.status.pending'), navigate: true);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Profile Complete Error: '.$e->getMessage());
            session()->flash('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    #[Layout('components.layouts.dashboard')]
    public function render()
    {
        return view('livewire.profile-complete', [
            'jenisKelaminOptions' => JenisKelaminEnum::cases(),
            'agamaOptions' => AgamaEnum::cases(),
            'golDarahOptions' => GolDarahEnum::cases(),
            'statusPegawaiOptions' => StatusPegawaiEnum::cases(),
            'pangkatGolOptions' => PangkatGolEnum::cases(),
            'jenjangMengajarOptions' => JenjangMengajarEnum::cases(),
            'sertifikatPendidikOptions' => SertifikatPendidikEnum::cases(),
            'pendidikanOptions' => PendidikanEnum::cases(),
        ]);
    }
}
