<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('profile_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_profile_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // submitter
            $table->json('payload');
            $table->enum('status', ['pending', 'approved', 'rejected', 'partial'])->default('pending');
            $table->json('requires_levels')->nullable(); // e.g. ["kecamatan","kabupaten"]
            $table->string('current_level')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('profile_submissions');
    }
};
