<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TruncateMemberTablesSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Truncating member tables...');

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        DB::table('work_data')->truncate();
        $this->command->info('- work_data table truncated');

        DB::table('member_profiles')->truncate();
        $this->command->info('- member_profiles table truncated');

        // Delete users with anggota role only
        $anggotaUsers = DB::table('model_has_roles')
            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->where('roles.name', 'anggota')
            ->pluck('model_has_roles.model_id');

        if ($anggotaUsers->isNotEmpty()) {
            DB::table('users')->whereIn('id', $anggotaUsers)->delete();
            $this->command->info('- Deleted ' . $anggotaUsers->count() . ' users with anggota role');
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->command->info('✓ All member tables cleared successfully!');
    }
}
