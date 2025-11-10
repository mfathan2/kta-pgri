<?php

namespace Database\Seeders;

use App\Models\KtaCard;
use Illuminate\Database\Seeder;

class KtaCardSeeder extends Seeder
{
    public function run(): void
    {
        KtaCard::factory()->count(20)->create();
    }
}
