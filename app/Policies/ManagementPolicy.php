<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Management;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ManagementPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Management');
    }

    public function view(AuthUser $authUser, Management $management): bool
    {
        return $authUser->can('View:Management');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Management');
    }

    public function update(AuthUser $authUser, Management $management): bool
    {
        return $authUser->can('Update:Management');
    }

    public function delete(AuthUser $authUser, Management $management): bool
    {
        return $authUser->can('Delete:Management');
    }

    public function restore(AuthUser $authUser, Management $management): bool
    {
        return $authUser->can('Restore:Management');
    }

    public function forceDelete(AuthUser $authUser, Management $management): bool
    {
        return $authUser->can('ForceDelete:Management');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Management');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Management');
    }

    public function replicate(AuthUser $authUser, Management $management): bool
    {
        return $authUser->can('Replicate:Management');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Management');
    }

    /**
     * Validasi apakah user bisa assign role tertentu
     */
    public function assignRole(AuthUser $authUser, string $roleName): bool
    {
        // Super admin bisa assign semua role
        if ($authUser->hasRole('super_admin')) {
            return true;
        }

        // Admin provinsi bisa assign admin_provinsi, admin_kabupaten, dan anggota
        if ($authUser->hasRole('admin_provinsi')) {
            return in_array($roleName, ['admin_provinsi', 'admin_kabupaten', 'anggota']);
        }

        // Admin kabupaten bisa assign admin_kecamatan dan anggota
        if ($authUser->hasRole('admin_kabupaten')) {
            return in_array($roleName, ['admin_kecamatan', 'anggota']);
        }

        // Admin kecamatan hanya bisa assign anggota
        if ($authUser->hasRole('admin_kecamatan')) {
            return $roleName === 'anggota';
        }

        // Default: tidak bisa assign role
        return false;
    }
}
