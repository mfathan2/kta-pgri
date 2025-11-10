<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserDocumentFactory extends Factory
{
    protected $model = UserDocument::class;

    public function definition()
    {
        $user = User::inRandomOrder()->first();

        return [
            'user_id' => $user ? $user->id : null,
            'document_type' => $this->faker->word(),
            'file_path' => $this->faker->filePath(),
            'file_name' => $this->faker->word().'.pdf',
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
            'uploaded_at' => $this->faker->dateTime(),
        ];
    }
}
