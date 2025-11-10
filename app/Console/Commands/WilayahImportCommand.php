<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class WilayahImportCommand extends Command
{
    protected $signature = 'wilayah:import';

    protected $description = 'Import wilayah data from JSON files';

    public function handle()
    {
        $basePath = public_path('data_with_coords');

        // Import Provinces (from provinsi.json)
        $provinsiFile = $basePath.'/provinsi/provinsi.json';
        if (File::exists($provinsiFile)) {
            $data = json_decode(File::get($provinsiFile), true);
            $batch = [];
            foreach ($data as $id => $item) {
                if (! empty($item['name'])) {
                    $batch[] = [
                        'id' => $id,
                        'name' => $item['name'],
                        'latitude' => $item['lat'] ?? null,
                        'longitude' => $item['lng'] ?? null,
                    ];
                }
                if (count($batch) >= 500) {
                    DB::table('ref_wilayah_provinces')->insert($batch);
                    $batch = [];
                }
            }
            if (count($batch) > 0) {
                DB::table('ref_wilayah_provinces')->insert($batch);
            }
            $this->info('Provinces imported.');
        }

        // Import Regencies (from kabupaten_kota/*.json)
        $kabPath = $basePath.'/kabupaten_kota';
        if (File::exists($kabPath)) {
            $batch = [];
            foreach (File::files($kabPath) as $file) {
                $filename = basename($file);
                // kab-11.json => province_id = 11
                preg_match('/kab-(\d+)\.json/', $filename, $matches);
                $province_id = $matches[1] ?? null;
                $data = json_decode(File::get($file), true);
                foreach ($data as $id => $item) {
                    if (! empty($item['name']) && $province_id) {
                        $batch[] = [
                            'id' => $province_id.$id,
                            'province_id' => $province_id,
                            'name' => $item['name'],
                            'latitude' => $item['lat'] ?? null,
                            'longitude' => $item['lng'] ?? null,
                        ];
                    }
                    if (count($batch) >= 500) {
                        DB::table('ref_wilayah_regencies')->insert($batch);
                        $batch = [];
                    }
                }
            }
            if (count($batch) > 0) {
                DB::table('ref_wilayah_regencies')->insert($batch);
            }
            $this->info('Regencies imported.');
        }

        // Import Districts (from kecamatan/*.json)
        $kecPath = $basePath.'/kecamatan';
        if (File::exists($kecPath)) {
            $batch = [];
            foreach (File::files($kecPath) as $file) {
                $filename = basename($file);
                // kec-11-01.json => regency_id = 1101
                preg_match('/kec-(\d+)-(\d+)\.json/', $filename, $matches);
                $province_id = $matches[1] ?? null;
                $regency_id = $province_id && isset($matches[2]) ? $province_id.$matches[2] : null;
                $data = json_decode(File::get($file), true);
                foreach ($data as $id => $item) {
                    if (! empty($item['name']) && $regency_id) {
                        $batch[] = [
                            'id' => $regency_id.$id,
                            'regency_id' => $regency_id,
                            'name' => $item['name'],
                            'latitude' => $item['lat'] ?? null,
                            'longitude' => $item['lng'] ?? null,
                        ];
                    }
                    if (count($batch) >= 500) {
                        DB::table('ref_wilayah_districts')->insert($batch);
                        $batch = [];
                    }
                }
            }
            if (count($batch) > 0) {
                DB::table('ref_wilayah_districts')->insert($batch);
            }
            $this->info('Districts imported.');
        }

        // Import Villages (from kelurahan_desa/*.json)
        $desaPath = $basePath.'/kelurahan_desa';
        if (File::exists($desaPath)) {
            $batch = [];
            foreach (File::files($desaPath) as $file) {
                $filename = basename($file);
                // desa-11-01-01.json => district_id = 110101
                preg_match('/desa-(\d+)-(\d+)-(\d+)\.json/', $filename, $matches);
                $province_id = $matches[1] ?? null;
                $regency_id = $matches[2] ?? null;
                $district_id = $province_id && $regency_id && isset($matches[3]) ? $province_id.$regency_id.$matches[3] : null;
                $data = json_decode(File::get($file), true);
                foreach ($data as $id => $item) {
                    if (! empty($item['name']) && $district_id) {
                        $batch[] = [
                            'id' => $district_id.$id,
                            'district_id' => $district_id,
                            'name' => $item['name'],
                            'latitude' => $item['lat'] ?? null,
                            'longitude' => $item['lng'] ?? null,
                        ];
                    }
                    if (count($batch) >= 500) {
                        DB::table('ref_wilayah_villages')->insert($batch);
                        $batch = [];
                    }
                }
            }
            if (count($batch) > 0) {
                DB::table('ref_wilayah_villages')->insert($batch);
            }
            $this->info('Villages imported.');
        }

        $this->info('Wilayah import completed.');
    }
}
