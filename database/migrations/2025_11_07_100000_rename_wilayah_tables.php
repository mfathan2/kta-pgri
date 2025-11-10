<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('provinces', 'ref_wilayah_provinces');
        Schema::rename('regencies', 'ref_wilayah_regencies');
        Schema::rename('districts', 'ref_wilayah_districts');
        Schema::rename('villages', 'ref_wilayah_villages');
    }

    public function down(): void
    {
        Schema::rename('ref_wilayah_provinces', 'provinces');
        Schema::rename('ref_wilayah_regencies', 'regencies');
        Schema::rename('ref_wilayah_districts', 'districts');
        Schema::rename('ref_wilayah_villages', 'villages');
    }
};
