<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('managements', function (Blueprint $table) {
            // Update wilayah_type enum to include all levels
            $table->dropColumn('wilayah_type');
        });

        Schema::table('managements', function (Blueprint $table) {
            $table->enum('wilayah_type', ['provinsi', 'kabupaten', 'kecamatan', 'desa'])->after('role_id');

            // wilayah_id now can reference multiple tables based on wilayah_type
            // provinsi: ref_wilayah_provinces
            // kabupaten: ref_wilayah_regencies
            // kecamatan: ref_wilayah_districts
            // desa: ref_wilayah_villages
        });
    }

    public function down(): void
    {
        Schema::table('managements', function (Blueprint $table) {
            $table->dropColumn('wilayah_type');
        });

        Schema::table('managements', function (Blueprint $table) {
            $table->enum('wilayah_type', ['kecamatan', 'provinsi'])->after('role_id');
        });
    }
};
