<?php

namespace Database\Seeders;

use App\Models\WorkData;
use Illuminate\Database\Seeder;

class WorkDataSeeder extends Seeder
{
    public function run(): void
    {
        WorkData::factory()->count(30)->create();
    }
}
