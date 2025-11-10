<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_data', function (Blueprint $table) {
            // Rename columns to match work_locations naming
            $table->renameColumn('id_prov', 'province_id');
            $table->renameColumn('id_kab', 'regency_id');
            $table->renameColumn('id_kec', 'district_id');
            $table->renameColumn('id_kel', 'village_id');
        });
    }

    public function down(): void
    {
        Schema::table('work_data', function (Blueprint $table) {
            $table->renameColumn('province_id', 'id_prov');
            $table->renameColumn('regency_id', 'id_kab');
            $table->renameColumn('district_id', 'id_kec');
            $table->renameColumn('village_id', 'id_kel');
        });
    }
};
