<?php

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:User');
    }

    public function view(AuthUser $authUser): bool
    {
        return $authUser->can('View:User');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:User');
    }

    public function update(AuthUser $authUser): bool
    {
        return $authUser->can('Update:User');
    }

    public function delete(AuthUser $authUser): bool
    {
        return $authUser->can('Delete:User');
    }

    public function restore(AuthUser $authUser): bool
    {
        return $authUser->can('Restore:User');
    }

    public function forceDelete(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDelete:User');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:User');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:User');
    }

    public function replicate(AuthUser $authUser): bool
    {
        return $authUser->can('Replicate:User');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:User');
    }

    /**
     * Validasi apakah user bisa assign role tertentu ke user target
     */
    public function assignRole(AuthUser $authUser, \App\Models\User $targetUser, string $roleName): bool
    {
        // Super admin bisa assign semua role
        if ($authUser->hasRole('super_admin')) {
            return true;
        }

        // Get management data dari auth user
        $authManagement = \App\Models\Management::where('user_id', $authUser->id)->first();

        if (! $authManagement) {
            return false;
        }

        // Admin provinsi bisa assign admin_provinsi, admin_kabupaten, dan anggota
        if ($authUser->hasRole('admin_provinsi')) {
            if (! in_array($roleName, ['admin_provinsi', 'admin_kabupaten', 'anggota'])) {
                return false;
            }

            // Validasi work_data user target harus di provinsi yang sama
            if ($targetUser->memberProfile && $targetUser->memberProfile->workData) {
                return $targetUser->memberProfile->workData->work_province_id == $authManagement->wilayah_id;
            }

            return true; // Allow jika belum ada work_data
        }

        // Admin kabupaten bisa assign admin_kecamatan dan anggota
        if ($authUser->hasRole('admin_kabupaten')) {
            if (! in_array($roleName, ['admin_kecamatan', 'anggota'])) {
                return false;
            }

            // Validasi work_data user target harus di kabupaten yang sama
            if ($targetUser->memberProfile && $targetUser->memberProfile->workData) {
                return $targetUser->memberProfile->workData->work_regency_id == $authManagement->wilayah_id;
            }

            return true; // Allow jika belum ada work_data
        }

        // Admin kecamatan hanya bisa assign anggota
        if ($authUser->hasRole('admin_kecamatan')) {
            if ($roleName !== 'anggota') {
                return false;
            }

            // Validasi work_data user target harus di kecamatan yang sama
            if ($targetUser->memberProfile && $targetUser->memberProfile->workData) {
                return $targetUser->memberProfile->workData->work_district_id == $authManagement->wilayah_id;
            }

            return true; // Allow jika belum ada work_data
        }

        // Default: tidak bisa assign role
        return false;
    }
}
