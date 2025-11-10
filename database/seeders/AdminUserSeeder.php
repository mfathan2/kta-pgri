<?php

namespace Database\Seeders;

use App\Models\Management;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating admin users...');

        // Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@ktapgri.or.id'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        if (! $superAdmin->hasRole('super_admin')) {
            $superAdmin->assignRole('super_admin');
            $this->command->info('Super Admin created: superadmin@ktapgri.or.id / password');
        }

        // Admin Provinsi - Aceh (ID: 11)
        $adminProvinsi = User::firstOrCreate(
            ['email' => 'adminprovinsi@ktapgri.or.id'],
            [
                'name' => 'Admin Provinsi Aceh',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        if (! $adminProvinsi->hasRole('admin_provinsi')) {
            $adminProvinsi->assignRole('admin_provinsi');
            $this->command->info('Admin Provinsi created: adminprovinsi@ktapgri.or.id / password');
        }

        // Create management record for admin provinsi
        $roleProvinsi = Role::where('name', 'admin_provinsi')->first();
        Management::firstOrCreate(
            [
                'user_id' => $adminProvinsi->id,
                'role_id' => $roleProvinsi->id,
            ],
            [
                'wilayah_type' => 'provinsi',
                'wilayah_id' => 11, // Aceh
                'periode' => '2025-2030',
            ]
        );

        // Admin Kabupaten - Aceh Besar (ID: 1108)
        $adminKabupaten = User::firstOrCreate(
            ['email' => 'adminkabupaten@ktapgri.or.id'],
            [
                'name' => 'Admin Kabupaten Aceh Besar',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        if (! $adminKabupaten->hasRole('admin_kabupaten')) {
            $adminKabupaten->assignRole('admin_kabupaten');
            $this->command->info('Admin Kabupaten created: adminkabupaten@ktapgri.or.id / password');
        }

        // Create management record for admin kabupaten
        $roleKabupaten = Role::where('name', 'admin_kabupaten')->first();
        Management::firstOrCreate(
            [
                'user_id' => $adminKabupaten->id,
                'role_id' => $roleKabupaten->id,
            ],
            [
                'wilayah_type' => 'kabupaten',
                'wilayah_id' => 1108, // Aceh Besar
                'periode' => '2025-2030',
            ]
        );

        // Admin Kecamatan - Kuta Malaka (ID: 1108101)
        $adminKecamatan = User::firstOrCreate(
            ['email' => 'adminkecamatan@ktapgri.or.id'],
            [
                'name' => 'Admin Kecamatan Kuta Malaka',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        if (! $adminKecamatan->hasRole('admin_kecamatan')) {
            $adminKecamatan->assignRole('admin_kecamatan');
            $this->command->info('Admin Kecamatan created: adminkecamatan@ktapgri.or.id / password');
        }

        // Create management record for admin kecamatan
        $roleKecamatan = Role::where('name', 'admin_kecamatan')->first();
        Management::firstOrCreate(
            [
                'user_id' => $adminKecamatan->id,
                'role_id' => $roleKecamatan->id,
            ],
            [
                'wilayah_type' => 'kecamatan',
                'wilayah_id' => 1108101, // Kuta Malaka
                'periode' => '2025-2030',
            ]
        );

        // Test user anggota (tidak bisa login ke admin)
        $anggota = User::firstOrCreate(
            ['email' => 'anggota@ktapgri.or.id'],
            [
                'name' => 'Test Anggota',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        if (! $anggota->hasRole('anggota')) {
            $anggota->assignRole('anggota');
            $this->command->info('Test Anggota created: anggota@ktapgri.or.id / password (TIDAK BISA LOGIN ADMIN)');
        }

        $this->command->info('Admin users and management records created successfully!');
    }
}
