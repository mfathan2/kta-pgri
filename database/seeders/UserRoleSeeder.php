<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = Role::all();
        // Buat minimal satu user untuk setiap role
        foreach ($roles as $role) {
            $email = $role->name.'@example.com';
            $user = User::factory()->create([
                'name' => ucfirst($role->name),
                'email' => $email,
            ]);
            DB::table('model_has_roles')->insert([
                'role_id' => $role->id,
                'model_type' => User::class,
                'model_id' => $user->id,
            ]);
        }

        // Sisanya user random diassign role acak
        $users = User::where('email', 'not like', '%@example.com')->get();
        $roleIds = $roles->pluck('id')->toArray();
        foreach ($users as $user) {
            $roleId = Arr::random($roleIds);
            DB::table('model_has_roles')->insert([
                'role_id' => $roleId,
                'model_type' => User::class,
                'model_id' => $user->id,
            ]);
        }
    }
}
