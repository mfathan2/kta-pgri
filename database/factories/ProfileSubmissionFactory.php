<?php

namespace Database\Factories;

use App\Models\ProfileSubmission;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProfileSubmission>
 */
class ProfileSubmissionFactory extends Factory
{
    protected $model = ProfileSubmission::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'payload' => [
                'name' => $this->faker->name(),
                'email' => $this->faker->email(),
                'phone' => $this->faker->phoneNumber(),
                'address' => $this->faker->address(),
            ],
            'type' => $this->faker->randomElement(['update', 'correction']),
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
            'notes' => $this->faker->sentence(),
            'created_at' => $this->faker->dateTimeBetween('-1 month'),
            'updated_at' => $this->faker->dateTimeBetween('-1 month'),
        ];
    }
}
