<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WorkData;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkDataFactory extends Factory
{
    protected $model = WorkData::class;

    public function definition()
    {
        return [
            'user_id' => User::inRandomOrder()->value('id') ?? 1,
            'nip' => $this->faker->numerify('##############'),
            'nuptk' => $this->faker->numerify('################'),
            'pangkat_gol' => $this->faker->randomElement(['III/a', 'III/b', 'IV/a', 'IV/b']),
            'jabatan' => $this->faker->randomElement(['Guru', 'Kepala Sekolah', 'Wakil Kepala']),
            'unit_kerja' => $this->faker->company(),
            'status_kepegawaian' => $this->faker->randomElement(['PNS', 'PPPK', 'Honorer', 'GTY', 'Swasta']),
            'work_province_id' => \App\Models\Province::inRandomOrder()->value('id'),
            'work_regency_id' => \App\Models\Regency::inRandomOrder()->value('id'),
            'work_district_id' => \App\Models\District::inRandomOrder()->value('id'),
            'work_village_id' => \App\Models\Village::inRandomOrder()->value('id'),
            'tmt_cpns' => $this->faker->date(),
            'nama_instansi' => $this->faker->company().' School',
            'jenjang_mengajar' => $this->faker->randomElement(['SD', 'SMP', 'SMA', 'SMK']),
            'mata_pelajaran' => $this->faker->randomElement(['Matematika', 'IPA', 'IPS', 'Bahasa Indonesia', 'Bahasa Inggris']),
            'sertifikat_pendidik' => $this->faker->randomElement(['Ya', 'Tidak']),
            'pendidikan' => $this->faker->randomElement(['S1', 'S2', 'S3']),
            'alamat' => $this->faker->address(),
        ];
    }
}
