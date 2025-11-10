<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            // Create admin users for testing
            AdminUserSeeder::class,
            // Import wilayah data first (required for member data)
            WilayahSeeder::class,
            // Import real member data from CSV
            MemberDataImportSeeder::class,
            // Assign member role to imported users
            AssignMemberRoleSeeder::class,
            // Optional seeders
            PaymentMethodSeeder::class,
        ]);
    }
}
