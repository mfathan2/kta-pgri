<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('work_data', function (Blueprint $table) {
            // Check if columns don't exist before adding
            if (! Schema::hasColumn('work_data', 'work_province_id')) {
                $table->unsignedBigInteger('work_province_id')->nullable()->after('status_kepegawaian');
            }
            if (! Schema::hasColumn('work_data', 'work_regency_id')) {
                $table->unsignedBigInteger('work_regency_id')->nullable()->after('work_province_id');
            }
            if (! Schema::hasColumn('work_data', 'work_district_id')) {
                $table->unsignedBigInteger('work_district_id')->nullable()->after('work_regency_id');
            }
            if (! Schema::hasColumn('work_data', 'work_village_id')) {
                $table->unsignedBigInteger('work_village_id')->nullable()->after('work_district_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('work_data', function (Blueprint $table) {
            $table->dropColumn(['work_province_id', 'work_regency_id', 'work_district_id', 'work_village_id']);
        });
    }
};
