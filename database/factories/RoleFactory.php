<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoleFactory extends Factory
{
    protected $model = Role::class;

    public function definition()
    {
        return [
            'name' => $this->faker->jobTitle(),
            'guard_name' => 'web',
            'slug' => $this->faker->unique()->slug(),
            'description' => $this->faker->sentence(),
            'level' => $this->faker->numberBetween(1, 10),
        ];
    }
}
