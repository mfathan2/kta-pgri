<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use App\Models\Village;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class WilayahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Importing wilayah data from JSON files...');

        DB::beginTransaction();

        try {
            // Import Provinces
            $this->importProvinces();

            // Import Regencies (Kabupaten/Kota)
            $this->importRegencies();

            // Import Districts (Kecamatan)
            $this->importDistricts();

            // Import Villages (Kelurahan/Desa)
            $this->importVillages();

            DB::commit();

            $this->command->info('Wilayah data imported successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Error importing wilayah: '.$e->getMessage());
            throw $e;
        }
    }

    private function importProvinces(): void
    {
        $this->command->info('Importing provinces...');

        $file = public_path('data_with_coords/provinsi/provinsi.json');

        if (! File::exists($file)) {
            $this->command->error('Province file not found: '.$file);

            return;
        }

        $data = json_decode(File::get($file), true);

        foreach ($data as $code => $province) {
            Province::updateOrCreate(
                ['id' => $code],
                [
                    'name' => $province['name'],
                    'latitude' => $province['lat'],
                    'longitude' => $province['lng'],
                ]
            );
        }

        $this->command->info('Provinces imported: '.count($data));
    }

    private function importRegencies(): void
    {
        $this->command->info('Importing regencies...');

        $files = File::glob(public_path('data_with_coords/kabupaten_kota/kab-*.json'));
        $totalCount = 0;

        foreach ($files as $file) {
            // Extract province code from filename: kab-11.json -> 11
            $filename = basename($file, '.json');
            $provinceCode = str_replace('kab-', '', $filename);

            $data = json_decode(File::get($file), true);

            foreach ($data as $code => $regency) {
                $regencyId = $provinceCode.$code; // e.g., 11 + 01 = 1101

                Regency::updateOrCreate(
                    ['id' => $regencyId],
                    [
                        'province_id' => $provinceCode,
                        'name' => $regency['name'],
                        'latitude' => $regency['lat'],
                        'longitude' => $regency['lng'],
                    ]
                );

                $totalCount++;
            }
        }

        $this->command->info('Regencies imported: '.$totalCount);
    }

    private function importDistricts(): void
    {
        $this->command->info('Importing districts...');

        $files = File::glob(public_path('data_with_coords/kecamatan/kec-*.json'));
        $totalCount = 0;

        foreach ($files as $file) {
            // Extract province and regency code from filename: kec-11-01.json -> 11, 01
            $filename = basename($file, '.json');
            $parts = explode('-', str_replace('kec-', '', $filename));
            $provinceCode = $parts[0];
            $regencyCode = $parts[1];
            $regencyId = $provinceCode.$regencyCode; // e.g., 1101

            $data = json_decode(File::get($file), true);

            foreach ($data as $code => $district) {
                $districtId = $regencyId.$code; // e.g., 1101 + 010 = 1101010

                District::updateOrCreate(
                    ['id' => $districtId],
                    [
                        'regency_id' => $regencyId,
                        'name' => $district['name'],
                        'latitude' => $district['lat'],
                        'longitude' => $district['lng'],
                    ]
                );

                $totalCount++;
            }
        }

        $this->command->info('Districts imported: '.$totalCount);
    }

    private function importVillages(): void
    {
        $this->command->info('Importing villages...');

        $files = File::glob(public_path('data_with_coords/kelurahan_desa/keldesa-*.json'));

        if (empty($files)) {
            $this->command->warn('No village files found');

            return;
        }

        $totalCount = 0;
        $batch = [];
        $batchSize = 200;

        foreach ($files as $file) {
            // Extract codes from filename: keldesa-11-01-010.json -> 11, 01, 010
            $filename = basename($file, '.json');
            $parts = explode('-', str_replace('keldesa-', '', $filename));

            if (count($parts) < 3) {
                continue;
            }

            $provinceCode = $parts[0];
            $regencyCode = $parts[1];
            $districtCode = $parts[2];
            $districtId = $provinceCode.$regencyCode.$districtCode;

            $data = json_decode(File::get($file), true);

            foreach ($data as $code => $village) {
                $villageId = $districtId.$code; // e.g., 1101010 + 001 = 1101010001

                $batch[] = [
                    'id' => $villageId,
                    'district_id' => $districtId,
                    'name' => $village['name'],
                    'latitude' => $village['lat'] ?? null,
                    'longitude' => $village['lng'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $totalCount++;

                if (count($batch) >= $batchSize) {
                    Village::upsert($batch, ['id'], ['name', 'latitude', 'longitude', 'updated_at']);
                    $this->command->info("Villages imported: {$totalCount}");
                    $batch = [];
                    gc_collect_cycles(); // Free memory
                }
            }

            unset($data); // Free memory after each file
        }

        // Insert remaining batch
        if (! empty($batch)) {
            Village::upsert($batch, ['id'], ['name', 'latitude', 'longitude', 'updated_at']);
        }

        $this->command->info('Total villages imported: '.$totalCount);
    }
}
