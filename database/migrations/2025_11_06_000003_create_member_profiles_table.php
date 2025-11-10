<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nik')->nullable();
            $table->string('gelar_depan')->nullable();
            $table->string('nama_lengkap');
            $table->string('gelar_belakang')->nullable();
            $table->string('tmp_lhr')->nullable(); // tempat lahir
            $table->date('tgl_lhr')->nullable(); // tanggal lahir
            $table->string('jenis_kelamin')->nullable();
            $table->string('agama')->nullable();
            $table->string('gol_darah')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->string('pendidikan')->nullable();
            $table->string('pangkat_gol')->nullable();
            $table->string('tempat_tugas')->nullable();
            $table->string('mata_pelajaran')->nullable();
            $table->string('sertifikat_pendidik')->nullable();
            $table->string('jenjang_mengajar')->nullable();
            $table->string('status_pegawai')->nullable();
            $table->string('alamat_tinggal')->nullable();
            $table->string('alamat_ktp')->nullable();
            $table->string('pos')->nullable();
            $table->string('hp')->nullable();
            $table->string('kode_pos')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_profiles');
    }
};
