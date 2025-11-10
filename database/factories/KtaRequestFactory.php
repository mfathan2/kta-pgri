<?php

namespace Database\Factories;

use App\Models\KtaRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class KtaRequestFactory extends Factory
{
    protected $model = KtaRequest::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'status' => fake()->randomElement(['pending', 'approved', 'rejected']),
            'notes' => fake()->sentence(),
        ];
    }
}
