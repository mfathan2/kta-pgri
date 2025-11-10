<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // CLEANUP member_profiles - hapus field duplikat yang seharusnya di work_data
        if (Schema::hasColumn('member_profiles', 'pekerjaan')) {
            Schema::table('member_profiles', function (Blueprint $table) {
                $table->dropColumn([
                    'pekerjaan',        // duplikat, ada di work_data
                    'pendidikan',       // duplikat, ada di work_data
                    'pangkat_gol',      // duplikat, ada di work_data
                    'tempat_tugas',     // duplikat, ada di work_data
                    'mata_pelajaran',   // duplikat, ada di work_data
                    'sertifikat_pendidik', // duplikat, ada di work_data
                    'jenjang_mengajar', // duplikat, ada di work_data
                    'status_pegawai',   // duplikat, ada di work_data
                ]);
            });
        }

        // Rename hp -> no_hp untuk consistency
        if (Schema::hasColumn('member_profiles', 'hp')) {
            Schema::table('member_profiles', function (Blueprint $table) {
                $table->renameColumn('hp', 'no_hp');
            });
        }

        // Tambah field wilayah untuk member_profiles
        if (! Schema::hasColumn('member_profiles', 'provinsi_id')) {
            Schema::table('member_profiles', function (Blueprint $table) {
                $table->unsignedBigInteger('provinsi_id')->nullable()->after('kode_pos');
                $table->unsignedBigInteger('kabupaten_id')->nullable()->after('provinsi_id');
                $table->unsignedBigInteger('kecamatan_id')->nullable()->after('kabupaten_id');
                $table->unsignedBigInteger('desa_id')->nullable()->after('kecamatan_id');
            });
        }

        // CLEANUP work_data - hapus field dengan prefix id_* yang tidak jelas
        if (Schema::hasColumn('work_data', 'id_pekerjaan')) {
            Schema::table('work_data', function (Blueprint $table) {
                $table->dropColumn([
                    'id_pekerjaan',     // Tidak perlu
                    'pekerjaan_lain',   // Tidak perlu
                    'id_pendidikan',    // Ganti dengan enum pendidikan
                    'id_sp',            // Tidak jelas
                    'pangol',           // Duplikat dengan pangkat_gol
                    'id_serdik',        // Ganti dengan enum sertifikat_pendidik
                    'id_jemeng',        // Ganti dengan enum jenjang_mengajar
                    'jemeng_lain',      // Tidak perlu
                    'mapel',            // Duplikat dengan mata_pelajaran
                    'tmp_tgs',          // Gunakan alamat_tinggal
                ]);
            });
        }

        // Hapus kolom id_prov, id_kab, id_kec, id_kel yang masih ada (sudah diganti)
        if (Schema::hasColumn('work_data', 'id_prov')) {
            Schema::table('work_data', function (Blueprint $table) {
                $table->dropColumn(['id_prov', 'id_kab', 'id_kec', 'id_kel']);
            });
        }
    }

    public function down(): void
    {
        // Restore deleted columns (untuk rollback)
        Schema::table('member_profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('member_profiles', 'pekerjaan')) {
                $table->string('pekerjaan')->nullable();
                $table->string('pendidikan')->nullable();
                $table->string('pangkat_gol')->nullable();
                $table->string('tempat_tugas')->nullable();
                $table->string('mata_pelajaran')->nullable();
                $table->string('sertifikat_pendidik')->nullable();
                $table->string('jenjang_mengajar')->nullable();
                $table->string('status_pegawai')->nullable();
            }

            if (Schema::hasColumn('member_profiles', 'no_hp')) {
                $table->renameColumn('no_hp', 'hp');
            }

            if (Schema::hasColumn('member_profiles', 'provinsi_id')) {
                $table->dropColumn(['provinsi_id', 'kabupaten_id', 'kecamatan_id', 'desa_id']);
            }
        });

        Schema::table('work_data', function (Blueprint $table) {
            if (! Schema::hasColumn('work_data', 'id_pekerjaan')) {
                $table->unsignedBigInteger('id_pekerjaan')->nullable();
                $table->string('pekerjaan_lain')->nullable();
                $table->unsignedBigInteger('id_pendidikan')->nullable();
                $table->unsignedBigInteger('id_sp')->nullable();
                $table->string('pangol')->nullable();
                $table->unsignedBigInteger('id_serdik')->nullable();
                $table->unsignedBigInteger('id_jemeng')->nullable();
                $table->string('jemeng_lain')->nullable();
                $table->string('mapel')->nullable();
                $table->string('tmp_tgs')->nullable();
            }
        });
    }
};
