<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'anggota', 'guard_name' => 'web'],
            ['name' => 'admin_kecamatan', 'guard_name' => 'web'],
            ['name' => 'admin_kabupaten', 'guard_name' => 'web'],
            ['name' => 'admin_provinsi', 'guard_name' => 'web'],
            ['name' => 'super_admin', 'guard_name' => 'web'],
        ];
        foreach ($roles as $role) {
            \Spatie\Permission\Models\Role::create($role);
        }
    }
}
