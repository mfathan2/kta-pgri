<?php

namespace Database\Factories;

use App\Enums\AgamaEnum;
use App\Enums\GolDarahEnum;
use App\Enums\JenisKelaminEnum;
use App\Enums\PangkatGolEnum;
use App\Models\MemberProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MemberProfileFactory extends Factory
{
    protected $model = MemberProfile::class;

    public function definition()
    {
        return [
            'user_id' => User::inRandomOrder()->value('id') ?? User::factory(),
            'nik' => $this->faker->numerify('32###########'),
            'gelar_depan' => $this->faker->randomElement(['Dr.', 'H.', 'Ir.', null]),
            'nama_lengkap' => $this->faker->name(),
            'gelar_belakang' => $this->faker->randomElement(['M.Pd.', 'S.Pd.', 'M.Sc.', null]),
            'tmp_lhr' => $this->faker->city(),
            'tgl_lhr' => $this->faker->date(),
            'jenis_kelamin' => $this->faker->randomElement(JenisKelaminEnum::cases())->value,
            'agama' => $this->faker->randomElement(AgamaEnum::cases())->value,
            'gol_darah' => $this->faker->randomElement(GolDarahEnum::cases())->value,
            'pekerjaan' => $this->faker->jobTitle(),
            'pendidikan' => $this->faker->randomElement(['SMA', 'D3', 'S1', 'S2', 'S3']),
            'pangkat_gol' => $this->faker->randomElement(PangkatGolEnum::cases())->value,
            'tempat_tugas' => $this->faker->company(),
            'mata_pelajaran' => $this->faker->word(),
            'sertifikat_pendidik' => $this->faker->randomElement(['Ada', 'Tidak Ada']),
            'jenjang_mengajar' => $this->faker->randomElement(['SD', 'SMP', 'SMA', 'SMK', 'Perguruan Tinggi']),
            'alamat' => $this->faker->address(),
            'no_hp' => $this->faker->phoneNumber(),
            'kode_pos' => $this->faker->postcode(),
            'status' => $this->faker->randomElement(['active', 'inactive', 'pending']),
        ];
    }

    public function active()
    {
        return $this->state([
            'status' => 'active',
        ]);
    }

    public function pending()
    {
        return $this->state([
            'status' => 'pending',
        ]);
    }

    public function inactive()
    {
        return $this->state([
            'status' => 'inactive',
        ]);
    }
}
