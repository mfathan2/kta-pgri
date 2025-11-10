<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop foreign key from managements table first
        Schema::table('managements', function (Blueprint $table) {
            if (! app()->runningUnitTests()) {
                $table->dropForeign('managements_wilayah_id_foreign');
            }
        });

        // Drop work_locations table (tidak terpakai)
        Schema::dropIfExists('work_locations');

        // Standardize member_profiles wilayah fields (tempat tinggal)
        Schema::table('member_profiles', function (Blueprint $table) {
            // Rename ke naming yang konsisten: residence_* (tempat tinggal)
            if (Schema::hasColumn('member_profiles', 'provinsi_id')) {
                $table->renameColumn('provinsi_id', 'residence_province_id');
            }
            if (Schema::hasColumn('member_profiles', 'kabupaten_id')) {
                $table->renameColumn('kabupaten_id', 'residence_regency_id');
            }
            if (Schema::hasColumn('member_profiles', 'kecamatan_id')) {
                $table->renameColumn('kecamatan_id', 'residence_district_id');
            }
            if (Schema::hasColumn('member_profiles', 'desa_id')) {
                $table->renameColumn('desa_id', 'residence_village_id');
            }
        });

        // Standardize work_data wilayah fields (tempat kerja)
        Schema::table('work_data', function (Blueprint $table) {
            // Rename ke naming yang konsisten: work_* (tempat kerja)
            if (Schema::hasColumn('work_data', 'province_id')) {
                $table->renameColumn('province_id', 'work_province_id');
            }
            if (Schema::hasColumn('work_data', 'regency_id')) {
                $table->renameColumn('regency_id', 'work_regency_id');
            }
            if (Schema::hasColumn('work_data', 'district_id')) {
                $table->renameColumn('district_id', 'work_district_id');
            }
            if (Schema::hasColumn('work_data', 'village_id')) {
                $table->renameColumn('village_id', 'work_village_id');
            }

            // Rename alamat_tinggal -> work_address (lebih jelas)
            if (Schema::hasColumn('work_data', 'alamat_tinggal')) {
                $table->renameColumn('alamat_tinggal', 'work_address');
            }
        });
    }

    public function down(): void
    {
        // Restore work_locations table
        Schema::create('work_locations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('province_id')->nullable();
            $table->unsignedBigInteger('regency_id')->nullable();
            $table->unsignedBigInteger('district_id')->nullable();
            $table->unsignedBigInteger('village_id')->nullable();
            $table->string('name');
            $table->timestamps();
        });

        // Restore foreign key to managements table
        Schema::table('managements', function (Blueprint $table) {
            $table->foreign('wilayah_id')->references('id')->on('work_locations')->onDelete('cascade');
        });

        // Restore member_profiles naming
        Schema::table('member_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('member_profiles', 'residence_province_id')) {
                $table->renameColumn('residence_province_id', 'provinsi_id');
                $table->renameColumn('residence_regency_id', 'kabupaten_id');
                $table->renameColumn('residence_district_id', 'kecamatan_id');
                $table->renameColumn('residence_village_id', 'desa_id');
            }
        });

        // Restore work_data naming
        Schema::table('work_data', function (Blueprint $table) {
            if (Schema::hasColumn('work_data', 'work_province_id')) {
                $table->renameColumn('work_province_id', 'province_id');
                $table->renameColumn('work_regency_id', 'regency_id');
                $table->renameColumn('work_district_id', 'district_id');
                $table->renameColumn('work_village_id', 'village_id');
            }
            if (Schema::hasColumn('work_data', 'work_address')) {
                $table->renameColumn('work_address', 'alamat_tinggal');
            }
        });
    }
};
