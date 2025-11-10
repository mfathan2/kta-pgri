<?php

namespace Database\Seeders;

use App\Models\KtaRequest;
use Illuminate\Database\Seeder;

class KtaRequestSeeder extends Seeder
{
    public function run(): void
    {
        KtaRequest::factory()->count(20)->create();
    }
}
