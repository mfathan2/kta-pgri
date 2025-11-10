<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fix member_profiles tgl_lhr to date type
        Schema::table('member_profiles', function (Blueprint $table) {
            $table->date('tgl_lhr')->nullable()->change();
        });

        // Add missing columns to work_data if not exists
        if (! Schema::hasColumn('work_data', 'nip')) {
            Schema::table('work_data', function (Blueprint $table) {
                $table->string('nip')->nullable()->after('user_id');
                $table->string('nuptk')->nullable()->after('nip');
                $table->string('pangkat_gol')->nullable()->after('nuptk');
                $table->string('jabatan')->nullable()->after('pangkat_gol');
                $table->string('unit_kerja')->nullable()->after('jabatan');
                $table->string('status_kepegawaian')->nullable()->after('unit_kerja');
                $table->date('tmt_cpns')->nullable()->after('pangol');
                $table->string('nama_instansi')->nullable()->after('user_id');
                $table->string('status_pegawai')->nullable()->after('nama_instansi');
                $table->string('jenjang_mengajar')->nullable()->after('status_pegawai');
                $table->string('mata_pelajaran')->nullable()->after('jenjang_mengajar');
                $table->string('sertifikat_pendidik')->nullable()->after('mata_pelajaran');
                $table->string('pendidikan')->nullable()->after('sertifikat_pendidik');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('work_data', 'nip')) {
            Schema::table('work_data', function (Blueprint $table) {
                $table->dropColumn([
                    'nip', 'nuptk', 'pangkat_gol', 'jabatan', 'unit_kerja',
                    'status_kepegawaian', 'tmt_cpns', 'nama_instansi',
                    'status_pegawai', 'jenjang_mengajar', 'mata_pelajaran',
                    'sertifikat_pendidik', 'pendidikan',
                ]);
            });
        }
    }
};
