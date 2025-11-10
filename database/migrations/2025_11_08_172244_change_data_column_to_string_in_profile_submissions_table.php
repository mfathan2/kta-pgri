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
        Schema::table('profile_submissions', function (Blueprint $table) {
            // Change data column from json to string
            $table->string('data')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profile_submissions', function (Blueprint $table) {
            // Revert back to json
            $table->json('data')->nullable()->change();
        });
    }
};
