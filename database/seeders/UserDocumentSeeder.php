<?php

namespace Database\Seeders;

use App\Models\UserDocument;
use Illuminate\Database\Seeder;

class UserDocumentSeeder extends Seeder
{
    public function run(): void
    {
        UserDocument::factory()->count(30)->create();
    }
}
