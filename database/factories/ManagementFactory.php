<?php

namespace Database\Factories;

use App\Models\Management;
use App\Models\Role;
use App\Models\User;
use App\Models\WorkLocation;
use Illuminate\Database\Eloquent\Factories\Factory;

class ManagementFactory extends Factory
{
    protected $model = Management::class;

    public function definition()
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id ?? 1,
            'role_id' => Role::inRandomOrder()->first()->id ?? 1,
            'wilayah_type' => $this->faker->randomElement(['kecamatan', 'provinsi']),
            'wilayah_id' => WorkLocation::inRandomOrder()->first()->id ?? 1,
            'periode' => $this->faker->year(),
        ];
    }
}
