<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('profile_submission_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_submission_id')->constrained('profile_submissions')->onDelete('cascade');
            $table->foreignId('approver_id')->constrained('users')->onDelete('cascade');
            $table->enum('action', ['approved', 'rejected', 'requested_changes']);
            $table->string('level'); // 'kecamatan' or 'kabupaten'
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('profile_submission_approvals');
    }
};
