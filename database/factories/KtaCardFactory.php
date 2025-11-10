<?php

namespace Database\Factories;

use App\Models\KtaCard;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class KtaCardFactory extends Factory
{
    protected $model = KtaCard::class;

    public function definition()
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id ?? 1,
            'card_number' => $this->faker->unique()->numerify('KTA########'),
            'issue_date' => $this->faker->date(),
            'expiry_date' => $this->faker->date(),
            'qr_code' => $this->faker->uuid(),
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
