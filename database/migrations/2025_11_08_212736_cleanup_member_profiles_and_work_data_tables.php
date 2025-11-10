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
        Schema::table('member_profiles', function (Blueprint $table) {
            // Drop kolom 'pos' (duplikat dari kode_pos)
            if (Schema::hasColumn('member_profiles', 'pos')) {
                $table->dropColumn('pos');
            }

            // Rename alamat_ktp menjadi alamat (hapus alamat_tinggal jika ada)
            if (Schema::hasColumn('member_profiles', 'alamat_tinggal')) {
                $table->dropColumn('alamat_tinggal');
            }

            if (Schema::hasColumn('member_profiles', 'alamat_ktp') && ! Schema::hasColumn('member_profiles', 'alamat')) {
                $table->renameColumn('alamat_ktp', 'alamat');
            }
        });

        Schema::table('work_data', function (Blueprint $table) {
            // Drop kolom status_pegawai (duplikat dari status_kepegawaian)
            if (Schema::hasColumn('work_data', 'status_pegawai')) {
                $table->dropColumn('status_pegawai');
            }

            // Rename work_address menjadi alamat
            if (Schema::hasColumn('work_data', 'work_address') && ! Schema::hasColumn('work_data', 'alamat')) {
                $table->renameColumn('work_address', 'alamat');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('member_profiles', function (Blueprint $table) {
            // Restore kolom 'pos'
            if (! Schema::hasColumn('member_profiles', 'pos')) {
                $table->string('pos')->nullable()->after('alamat');
            }

            // Restore alamat_tinggal
            if (! Schema::hasColumn('member_profiles', 'alamat_tinggal')) {
                $table->string('alamat_tinggal')->nullable()->after('status_pegawai');
            }

            // Rename alamat kembali ke alamat_ktp
            if (Schema::hasColumn('member_profiles', 'alamat') && ! Schema::hasColumn('member_profiles', 'alamat_ktp')) {
                $table->renameColumn('alamat', 'alamat_ktp');
            }
        });

        Schema::table('work_data', function (Blueprint $table) {
            // Restore status_pegawai
            if (! Schema::hasColumn('work_data', 'status_pegawai')) {
                $table->string('status_pegawai')->nullable()->after('id_sp');
            }

            // Rename alamat kembali ke work_address
            if (Schema::hasColumn('work_data', 'alamat') && ! Schema::hasColumn('work_data', 'work_address')) {
                $table->renameColumn('alamat', 'work_address');
            }
        });
    }
};
