<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->unsignedBigInteger('id_prov')->nullable();
            $table->unsignedBigInteger('id_kab')->nullable();
            $table->unsignedBigInteger('id_kec')->nullable();
            $table->unsignedBigInteger('id_kel')->nullable();
            $table->string('tmp_tgs')->nullable();
            $table->string('alamat_tinggal')->nullable();
            $table->unsignedBigInteger('id_pekerjaan')->nullable();
            $table->string('pekerjaan_lain')->nullable();
            $table->unsignedBigInteger('id_pendidikan')->nullable();
            $table->unsignedBigInteger('id_sp')->nullable();
            $table->string('pangol')->nullable();
            $table->unsignedBigInteger('id_serdik')->nullable();
            $table->unsignedBigInteger('id_jemeng')->nullable();
            $table->string('jemeng_lain')->nullable();
            $table->string('mapel')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_data');
    }
};
