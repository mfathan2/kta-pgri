<?php

namespace App\Livewire;

use App\Actions\Profile\UpdateDocumentsAction;
use App\Actions\Profile\UpdatePersonalDataAction;
use App\Actions\Profile\UpdateWorkDataAction;
use App\Livewire\Concerns\ManagesWilayahDropdowns;
use App\Models\KtaCard;
use App\Models\MemberProfile;
use App\Models\ProfileSubmission;
use App\Models\WorkData;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

class DashboardNew extends Component
{
    use ManagesWilayahDropdowns, WithFileUploads;

    public $user;

    public $member;

    public $ktaCard;

    public $workData;

    // Modal State
    public $activeModal = null;

    public $showSuccessNotification = false;

    public $successMessage = '';

    public $showQRCode = false;

    public $showRejectionModal = false;

    public $rejectionReason = '';

    // Form Data
    public $personalData = [];

    public $workDataForm = [];

    // File Uploads
    public $foto;

    public $ktp_file;

    public $ijazah_file;

    // Submission Status
    public $pendingUpdateSubmission = null;

    public $personalDataSubmission = null;

    public $workDataSubmission = null;

    public $documentsSubmission = null;

    public function mount(): void
    {
        $this->user = Auth::user();
        $this->member = MemberProfile::where('user_id', Auth::id())->first();
        $this->ktaCard = KtaCard::where('user_id', Auth::id())->first();
        $this->workData = WorkData::where('user_id', Auth::id())->first();

        // Check for pending profile_update submission (for backward compatibility)
        $this->pendingUpdateSubmission = ProfileSubmission::where('user_id', Auth::id())
            ->where('type', 'profile_update')
            ->where('status', 'pending')
            ->first();

        // Load latest submissions for each update type
        $this->loadSubmissionStatuses();

        // Load provinces using trait method
        $this->loadProvinces();

        // Initialize form data
        $this->initializePersonalData();
        $this->initializeWorkData();
    }

    protected function loadSubmissionStatuses(): void
    {
        // Get latest submission for personal_data
        $this->personalDataSubmission = ProfileSubmission::where('user_id', Auth::id())
            ->where('type', 'profile_update')
            ->where('data', 'personal_data')
            ->latest('submitted_at')
            ->first();

        // Get latest submission for work_data
        $this->workDataSubmission = ProfileSubmission::where('user_id', Auth::id())
            ->where('type', 'profile_update')
            ->where('data', 'work_data')
            ->latest('submitted_at')
            ->first();

        // Get latest submission for documents
        $this->documentsSubmission = ProfileSubmission::where('user_id', Auth::id())
            ->where('type', 'profile_update')
            ->where('data', 'documents')
            ->latest('submitted_at')
            ->first();
    }

    protected function initializePersonalData(): void
    {
        if (! $this->member) {
            return;
        }

        $this->personalData = [
            'nama_lengkap' => $this->member->nama_lengkap,
            'nik' => $this->member->nik,
            'gelar_depan' => $this->member->gelar_depan,
            'gelar_belakang' => $this->member->gelar_belakang,
            'tmp_lhr' => $this->member->tmp_lhr,
            'tgl_lhr' => $this->member->tgl_lhr ? date('Y-m-d', strtotime($this->member->tgl_lhr)) : null,
            'jenis_kelamin' => $this->member->jenis_kelamin,
            'agama' => $this->member->agama,
            'gol_darah' => $this->member->gol_darah,
            'no_hp' => $this->member->no_hp,
            'alamat' => $this->member->alamat,
            'residence_province_id' => $this->member->residence_province_id,
            'residence_regency_id' => $this->member->residence_regency_id,
            'residence_district_id' => $this->member->residence_district_id,
            'residence_village_id' => $this->member->residence_village_id,
            'kode_pos' => $this->member->kode_pos,
        ];

        // Load residence wilayah using trait method
        $this->loadResidenceWilayah($this->member);
    }

    protected function initializeWorkData(): void
    {
        if (! $this->workData) {
            return;
        }

        $this->workDataForm = [
            'nip' => $this->workData->nip,
            'nuptk' => $this->workData->nuptk,
            'nama_instansi' => $this->workData->nama_instansi,
            'status_kepegawaian' => $this->workData->status_kepegawaian,
            'jenjang_mengajar' => $this->workData->jenjang_mengajar,
            'mata_pelajaran' => $this->workData->mata_pelajaran,
            'pangkat_gol' => $this->workData->pangkat_gol,
            'jabatan' => $this->workData->jabatan,
            'unit_kerja' => $this->workData->unit_kerja,
            'tmt_cpns' => $this->workData->tmt_cpns ? date('Y-m-d', strtotime($this->workData->tmt_cpns)) : null,
            'sertifikat_pendidik' => $this->workData->sertifikat_pendidik,
            'pendidikan' => $this->workData->pendidikan,
            'work_province_id' => $this->workData->work_province_id,
            'work_regency_id' => $this->workData->work_regency_id,
            'work_district_id' => $this->workData->work_district_id,
            'work_village_id' => $this->workData->work_village_id,
            'alamat' => $this->workData->alamat,
        ];

        // Load work wilayah using trait method
        $this->loadWorkWilayah($this->workData);
    }

    public function updatePersonalData(): void
    {
        $this->validate([
            'personalData.nama_lengkap' => 'required|string|max:255',
            'personalData.nik' => 'required|numeric|digits:16',
            'personalData.tmp_lhr' => 'required|string|max:255',
            'personalData.tgl_lhr' => 'required|date',
            'personalData.jenis_kelamin' => 'required',
            'personalData.agama' => 'required',
            'personalData.gol_darah' => 'nullable',
            'personalData.no_hp' => 'required|string|max:20',
            'personalData.alamat' => 'nullable|string',
            'personalData.kode_pos' => 'nullable|string|max:10',
            'personalData.residence_province_id' => 'nullable|exists:ref_wilayah_provinces,id',
            'personalData.residence_regency_id' => 'nullable|exists:ref_wilayah_regencies,id',
            'personalData.residence_district_id' => 'nullable|exists:ref_wilayah_districts,id',
            'personalData.residence_village_id' => 'nullable|exists:ref_wilayah_villages,id',
        ]);

        $action = new UpdatePersonalDataAction;
        $result = $action->execute($this->personalData, $this->member, $this->workData);

        $this->handleActionResult($result);
    }

    public function updateWorkData(): void
    {
        $this->validate([
            'workDataForm.nama_instansi' => 'required|string|max:255',
            'workDataForm.nip' => 'nullable|string|max:50',
            'workDataForm.nuptk' => 'nullable|string|max:50',
            'workDataForm.status_kepegawaian' => 'nullable',
            'workDataForm.pangkat_gol' => 'nullable',
            'workDataForm.jenjang_mengajar' => 'required',
            'workDataForm.mata_pelajaran' => 'nullable|string|max:255',
            'workDataForm.sertifikat_pendidik' => 'nullable',
            'workDataForm.pendidikan' => 'nullable',
            'workDataForm.tmt_cpns' => 'nullable|date',
            'workDataForm.work_province_id' => 'nullable|exists:ref_wilayah_provinces,id',
            'workDataForm.work_regency_id' => 'nullable|exists:ref_wilayah_regencies,id',
            'workDataForm.work_district_id' => 'nullable|exists:ref_wilayah_districts,id',
            'workDataForm.work_village_id' => 'nullable|exists:ref_wilayah_villages,id',
            'workDataForm.alamat' => 'nullable|string',
        ]);

        $action = new UpdateWorkDataAction;
        $result = $action->execute($this->workDataForm, $this->workData, $this->member);

        if ($result['success'] && isset($result['workData'])) {
            $this->workData = $result['workData'];
        }

        $this->handleActionResult($result);
    }

    public function updateDocuments(): void
    {
        $this->validate([
            'foto' => 'nullable|image|max:2048',
            'ktp_file' => 'nullable|file|max:5120',
            'ijazah_file' => 'nullable|file|max:5120',
        ]);

        $action = new UpdateDocumentsAction;
        $result = $action->execute($this->foto, $this->ktp_file, $this->ijazah_file, $this->member, $this->workData);

        if ($result['success']) {
            // Reset file inputs
            $this->reset(['foto', 'ktp_file', 'ijazah_file']);
        }

        $this->handleActionResult($result);
    }

    protected function handleActionResult(array $result): void
    {
        $this->successMessage = $result['message'];
        $this->showSuccessNotification = true;

        if ($result['success']) {
            $this->activeModal = null;

            // Reload submission statuses to update card status badges
            $this->loadSubmissionStatuses();

            $this->dispatch('refresh');
        }
    }

    /**
     * Check if personal data has changes
     */
    #[Computed]
    public function hasPersonalDataChanges(): bool
    {
        if (! $this->member) {
            return false;
        }

        $originalData = [
            'nama_lengkap' => $this->member->nama_lengkap,
            'nik' => $this->member->nik,
            'gelar_depan' => $this->member->gelar_depan,
            'gelar_belakang' => $this->member->gelar_belakang,
            'tmp_lhr' => $this->member->tmp_lhr,
            'tgl_lhr' => $this->member->tgl_lhr ? date('Y-m-d', strtotime($this->member->tgl_lhr)) : null,
            'jenis_kelamin' => $this->member->jenis_kelamin,
            'agama' => $this->member->agama,
            'gol_darah' => $this->member->gol_darah,
            'no_hp' => $this->member->no_hp,
            'alamat' => $this->member->alamat,
            'residence_province_id' => $this->member->residence_province_id,
            'residence_regency_id' => $this->member->residence_regency_id,
            'residence_district_id' => $this->member->residence_district_id,
            'residence_village_id' => $this->member->residence_village_id,
            'kode_pos' => $this->member->kode_pos,
        ];

        foreach ($this->personalData as $key => $value) {
            if (($originalData[$key] ?? null) != $value) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if work data has changes
     */
    #[Computed]
    public function hasWorkDataChanges(): bool
    {
        if (! $this->workData) {
            return true; // Allow submit if creating new work data
        }

        $originalData = [
            'nip' => $this->workData->nip,
            'nuptk' => $this->workData->nuptk,
            'nama_instansi' => $this->workData->nama_instansi,
            'status_kepegawaian' => $this->workData->status_kepegawaian,
            'jenjang_mengajar' => $this->workData->jenjang_mengajar,
            'mata_pelajaran' => $this->workData->mata_pelajaran,
            'pangkat_gol' => $this->workData->pangkat_gol,
            'jabatan' => $this->workData->jabatan,
            'unit_kerja' => $this->workData->unit_kerja,
            'tmt_cpns' => $this->workData->tmt_cpns ? date('Y-m-d', strtotime($this->workData->tmt_cpns)) : null,
            'sertifikat_pendidik' => $this->workData->sertifikat_pendidik,
            'pendidikan' => $this->workData->pendidikan,
            'work_province_id' => $this->workData->work_province_id,
            'work_regency_id' => $this->workData->work_regency_id,
            'work_district_id' => $this->workData->work_district_id,
            'work_village_id' => $this->workData->work_village_id,
            'alamat' => $this->workData->alamat,
        ];

        foreach ($this->workDataForm as $key => $value) {
            if (($originalData[$key] ?? null) != $value) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if documents have changes
     */
    #[Computed]
    public function hasDocumentsChanges(): bool
    {
        return ! empty($this->foto) || ! empty($this->ktp_file) || ! empty($this->ijazah_file);
    }

    /**
     * Show rejection reason modal
     */
    public function showRejectionReason(string $reason): void
    {
        $this->rejectionReason = $reason;
        $this->showRejectionModal = true;
    }

    /**
     * Close rejection modal
     */
    public function closeRejectionModal(): void
    {
        $this->showRejectionModal = false;
        $this->rejectionReason = '';
    }

    #[Layout('components.layouts.dashboard')]
    public function render()
    {
        return view('livewire.dashboard-new');
    }
}
