<?php

namespace App\Livewire\Concerns;

use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use App\Models\Village;

trait ManagesWilayahDropdowns
{
    public $provinces = [];

    public $kabupatens = [];

    public $kecamatans = [];

    public $desas = [];

    public $kabupatensTugas = [];

    public $kecamatansTugas = [];

    public $desasTugas = [];

    /**
     * Load all provinces
     */
    protected function loadProvinces(): void
    {
        $this->provinces = Province::all();
    }

    /**
     * Load residence location dropdowns based on member data
     */
    protected function loadResidenceWilayah($member): void
    {
        if ($member->residence_province_id) {
            $this->kabupatens = Regency::where('province_id', $member->residence_province_id)->get();
        }

        if ($member->residence_regency_id) {
            $this->kecamatans = District::where('regency_id', $member->residence_regency_id)->get();
        }

        if ($member->residence_district_id) {
            $this->desas = Village::where('district_id', $member->residence_district_id)->get();
        }
    }

    /**
     * Load work location dropdowns based on work data
     */
    protected function loadWorkWilayah($workData): void
    {
        if ($workData->work_province_id) {
            $this->kabupatensTugas = Regency::where('province_id', $workData->work_province_id)->get();
        }

        if ($workData->work_regency_id) {
            $this->kecamatansTugas = District::where('regency_id', $workData->work_regency_id)->get();
        }

        if ($workData->work_district_id) {
            $this->desasTugas = Village::where('district_id', $workData->work_district_id)->get();
        }
    }

    /**
     * Livewire method: Load kabupaten when province changes
     */
    public function loadKabupaten(): void
    {
        if ($this->personalData['residence_province_id']) {
            $this->kabupatens = Regency::where('province_id', $this->personalData['residence_province_id'])->get();
            $this->personalData['residence_regency_id'] = null;
            $this->kecamatans = [];
            $this->desas = [];
        }
    }

    /**
     * Livewire method: Load kecamatan when regency changes
     */
    public function loadKecamatan(): void
    {
        if ($this->personalData['residence_regency_id']) {
            $this->kecamatans = District::where('regency_id', $this->personalData['residence_regency_id'])->get();
            $this->personalData['residence_district_id'] = null;
            $this->desas = [];
        }
    }

    /**
     * Livewire method: Load desa when district changes
     */
    public function loadDesa(): void
    {
        if ($this->personalData['residence_district_id']) {
            $this->desas = Village::where('district_id', $this->personalData['residence_district_id'])->get();
            $this->personalData['residence_village_id'] = null;
        }
    }

    /**
     * Livewire method: Load kabupaten tugas when work province changes
     */
    public function loadKabupatenTugas(): void
    {
        if ($this->workDataForm['work_province_id']) {
            $this->kabupatensTugas = Regency::where('province_id', $this->workDataForm['work_province_id'])->get();
            $this->workDataForm['work_regency_id'] = null;
            $this->kecamatansTugas = [];
            $this->desasTugas = [];
        }
    }

    /**
     * Livewire method: Load kecamatan tugas when work regency changes
     */
    public function loadKecamatanTugas(): void
    {
        if ($this->workDataForm['work_regency_id']) {
            $this->kecamatansTugas = District::where('regency_id', $this->workDataForm['work_regency_id'])->get();
            $this->workDataForm['work_district_id'] = null;
            $this->desasTugas = [];
        }
    }

    /**
     * Livewire method: Load desa tugas when work district changes
     */
    public function loadDesaTugas(): void
    {
        if ($this->workDataForm['work_district_id']) {
            $this->desasTugas = Village::where('district_id', $this->workDataForm['work_district_id'])->get();
            $this->workDataForm['work_village_id'] = null;
        }
    }
}
