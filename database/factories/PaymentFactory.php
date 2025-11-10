<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition()
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id ?? 1,
            'transaction_id' => $this->faker->uuid(),
            'amount' => $this->faker->randomFloat(2, 10000, 1000000),
            'payment_type' => $this->faker->word(),
            'payment_method' => $this->faker->word(),
            'status' => $this->faker->randomElement(['pending', 'paid', 'failed']),
            'midtrans_token' => $this->faker->uuid(),
            'paid_at' => $this->faker->dateTime(),
            'expired_at' => $this->faker->dateTime(),
        ];
    }
}
