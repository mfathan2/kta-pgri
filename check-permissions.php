<?php

use App\Models\User;
use Spatie\Permission\Models\Permission;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Widget Permissions ===\n";
$permissions = Permission::where('name', 'like', '%Chart%')->get(['id', 'name']);
foreach ($permissions as $perm) {
    echo "- {$perm->name}\n";
}

echo "\n=== Users with Roles ===\n";
$users = User::with('roles')->get();
foreach ($users as $user) {
    $roles = $user->roles->pluck('name')->implode(', ');
    echo "{$user->email} => {$roles}\n";

    // Check if has widget permission
    if ($user->hasRole('super_admin')) {
        echo "  ✓ Has super_admin role\n";
    }
    if ($user->can('View:StatusKepegawaanChart')) {
        echo "  ✓ Can view StatusKepegawaanChart\n";
    } else {
        echo "  ✗ Cannot view StatusKepegawaanChart\n";
    }
}
