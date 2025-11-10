<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class WilayahMapper
{
    private array $provinces = [];

    private array $regencies = [];

    private array $districts = [];

    private array $villages = [];

    private const ACEH_PROVINCE_ID = '11';

    public function __construct()
    {
        $this->loadData();
    }

    /**
     * Load data dari database - HANYA ACEH untuk performa maksimal
     */
    private function loadData(): void
    {
        // Load Aceh province only
        $province = DB::table('ref_wilayah_provinces')
            ->where('id', self::ACEH_PROVINCE_ID)
            ->first(['id', 'name']);

        if ($province) {
            $normalizedName = $this->normalizeName($province->name);
            $this->provinces[$normalizedName] = $province->id;
        }

        // Load regencies untuk Aceh only
        $regencies = DB::table('ref_wilayah_regencies')
            ->where('province_id', self::ACEH_PROVINCE_ID)
            ->get(['id', 'name', 'province_id']);

        $regencyIds = [];
        foreach ($regencies as $regency) {
            $normalizedName = $this->normalizeName($regency->name);
            $this->regencies[$normalizedName] = $regency->id;
            $regencyIds[] = $regency->id;
        }

        // Load districts untuk Aceh only menggunakan whereIn
        $districts = DB::table('ref_wilayah_districts')
            ->whereIn('regency_id', $regencyIds)
            ->get(['id', 'name', 'regency_id']);

        $districtIds = [];
        foreach ($districts as $district) {
            $normalizedName = $this->normalizeName($district->name);
            // Store with regency context untuk better matching
            $key = $district->regency_id.'_'.$normalizedName;
            $this->districts[$key] = $district->id;
            // Also store without context untuk fallback
            if (! isset($this->districts[$normalizedName])) {
                $this->districts[$normalizedName] = $district->id;
            }
            $districtIds[] = $district->id;
        }

        // Load villages untuk Aceh only menggunakan whereIn
        $villages = DB::table('ref_wilayah_villages')
            ->whereIn('district_id', $districtIds)
            ->get(['id', 'name', 'district_id']);

        foreach ($villages as $village) {
            $normalizedName = $this->normalizeName($village->name);
            // Store with district context untuk better matching
            $key = $village->district_id.'_'.$normalizedName;
            $this->villages[$key] = $village->id;
            // Also store without context untuk fallback
            if (! isset($this->villages[$normalizedName])) {
                $this->villages[$normalizedName] = $village->id;
            }
        }
    }    /**
     * Normalize location name for matching
     */
    private function normalizeName(string $name): string
    {
        // Remove common prefixes and normalize
        $name = strtoupper($name);
        $name = str_replace(['KAB. ', 'KOTA ', 'KEL. ', 'DESA '], '', $name);
        $name = trim($name);

        return $name;
    }

    /**
     * Find province ID by name
     */
    public function findProvinceId(string $name): ?string
    {
        $normalized = $this->normalizeName($name);

        return $this->provinces[$normalized] ?? null;
    }

    /**
     * Find regency ID by name
     */
    public function findRegencyId(string $name, ?string $provinceId = null): ?string
    {
        $normalized = $this->normalizeName($name);

        // Try exact match first
        if (isset($this->regencies[$normalized])) {
            // If province ID provided, verify it matches
            if ($provinceId) {
                $regencyId = $this->regencies[$normalized];
                if (str_starts_with($regencyId, $provinceId)) {
                    return $regencyId;
                }
            } else {
                return $this->regencies[$normalized];
            }
        }

        // Try partial match within province
        if ($provinceId) {
            foreach ($this->regencies as $regencyName => $regencyId) {
                if (str_starts_with($regencyId, $provinceId) && str_contains($regencyName, $normalized)) {
                    return $regencyId;
                }
            }
        }

        return null;
    }

    /**
     * Find district ID by name
     */
    public function findDistrictId(string $name, ?string $regencyId = null): ?string
    {
        $normalized = $this->normalizeName($name);

        // Try with regency context first
        if ($regencyId) {
            $key = $regencyId.'_'.$normalized;
            if (isset($this->districts[$key])) {
                return $this->districts[$key];
            }
        }

        // Try exact match without context
        if (isset($this->districts[$normalized])) {
            // If regency ID provided, verify it matches
            if ($regencyId) {
                $districtId = $this->districts[$normalized];
                if (str_starts_with($districtId, $regencyId)) {
                    return $districtId;
                }
            } else {
                return $this->districts[$normalized];
            }
        }

        // Try partial match within regency
        if ($regencyId) {
            foreach ($this->districts as $key => $districtId) {
                if (str_contains($key, '_') && str_starts_with($key, $regencyId.'_')) {
                    $districtName = substr($key, strlen($regencyId) + 1);
                    if (str_contains($districtName, $normalized) || str_contains($normalized, $districtName)) {
                        return $districtId;
                    }
                }
            }
        }

        return null;
    }

    /**
     * Find village ID by name
     */
    public function findVillageId(string $name, ?string $districtId = null): ?string
    {
        $normalized = $this->normalizeName($name);

        // Try with district context first
        if ($districtId) {
            $key = $districtId.'_'.$normalized;
            if (isset($this->villages[$key])) {
                return $this->villages[$key];
            }
        }

        // Try exact match without context
        if (isset($this->villages[$normalized])) {
            // If district ID provided, verify it matches
            if ($districtId) {
                $villageId = $this->villages[$normalized];
                if (str_starts_with($villageId, $districtId)) {
                    return $villageId;
                }
            } else {
                return $this->villages[$normalized];
            }
        }

        // Try partial match within district
        if ($districtId) {
            foreach ($this->villages as $key => $villageId) {
                if (str_contains($key, '_') && str_starts_with($key, $districtId.'_')) {
                    $villageName = substr($key, strlen($districtId) + 1);
                    if (str_contains($villageName, $normalized) || str_contains($normalized, $villageName)) {
                        return $villageId;
                    }
                }
            }
        }

        return null;
    }

    /**
     * Get statistics about loaded data
     */
    public function getStats(): array
    {
        return [
            'provinces' => count($this->provinces),
            'regencies' => count($this->regencies),
            'districts' => count($this->districts),
            'villages' => count($this->villages),
        ];
    }
}
