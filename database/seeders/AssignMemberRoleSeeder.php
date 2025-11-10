<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AssignMemberRoleSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Assigning anggota role to imported users...');
        $count = 0;
        $users = User::where('email', 'like', '%@ktapgri.or.id')->get();
        foreach ($users as $user) {
            // Set password default jika belum
            if (! Hash::check('password', $user->password)) {
                $user->password = Hash::make('password');
                $user->save();
            }
            if (! $user->hasRole('anggota')) {
                $user->assignRole('anggota');
                $count++;
            }
        }
        $this->command->info("Assigned 'anggota' role to {$count} users.");
    }
}
