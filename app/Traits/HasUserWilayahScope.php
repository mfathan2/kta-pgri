<?php

namespace App\Traits;

use App\Models\Management;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait HasUserWilayahScope
{
    /**
     * Apply wilayah scope for users based on authenticated user's management role
     */
    public static function scopeForAuthenticatedUser(Builder $query): Builder
    {
        $user = Auth::user();

        // Super admin can see all data
        if ($user->hasRole('super_admin')) {
            return $query;
        }

        // Get user's management data
        $management = Management::where('user_id', $user->id)->first();

        if (! $management) {
            // If no management record, return empty result
            return $query->whereRaw('1 = 0');
        }

        // Define role hierarchy (higher number = lower privilege)
        $roleHierarchy = [
            'super_admin' => 0,
            'admin_provinsi' => 1,
            'admin_kabupaten' => 2,
            'admin_kecamatan' => 3,
            'anggota' => 4,
        ];

        // Get current user's role level
        $userRoles = $user->roles->pluck('name')->toArray();
        $userRoleLevel = 99; // Default: lowest
        foreach ($userRoles as $roleName) {
            if (isset($roleHierarchy[$roleName])) {
                $userRoleLevel = min($userRoleLevel, $roleHierarchy[$roleName]);
            }
        }

        // Get roles that are lower than current user's role
        $allowedRoles = array_keys(array_filter($roleHierarchy, function ($level) use ($userRoleLevel) {
            return $level > $userRoleLevel; // Only roles with lower privilege
        }));

        // Filter users that:
        // 1. Have roles lower than current user's role
        // 2. Have member profiles with work data in the same wilayah OR don't have work data yet
        return $query->where(function ($q) use ($management, $allowedRoles) {
            // Filter by role hierarchy
            $q->whereHas('roles', function ($roleQuery) use ($allowedRoles) {
                $roleQuery->whereIn('name', $allowedRoles);
            })
                // Filter by wilayah
                ->where(function ($wilayahQuery) use ($management) {
                    $wilayahQuery->whereHas('memberProfile.workData', function ($workQuery) use ($management) {
                        return match ($management->wilayah_type) {
                            'provinsi' => $workQuery->where('work_province_id', $management->wilayah_id),
                            'kabupaten' => $workQuery->where('work_regency_id', $management->wilayah_id),
                            'kecamatan' => $workQuery->where('work_district_id', $management->wilayah_id),
                            'desa' => $workQuery->where('work_village_id', $management->wilayah_id),
                            default => $workQuery->whereRaw('1 = 0'),
                        };
                    })
                        ->orWhereDoesntHave('memberProfile.workData');
                });
        })
            // Also include users without any role (untuk di-assign role baru)
            ->orWhere(function ($q) use ($management) {
                $q->whereDoesntHave('roles')
                    ->where(function ($wilayahQuery) use ($management) {
                        $wilayahQuery->whereHas('memberProfile.workData', function ($workQuery) use ($management) {
                            return match ($management->wilayah_type) {
                                'provinsi' => $workQuery->where('work_province_id', $management->wilayah_id),
                                'kabupaten' => $workQuery->where('work_regency_id', $management->wilayah_id),
                                'kecamatan' => $workQuery->where('work_district_id', $management->wilayah_id),
                                'desa' => $workQuery->where('work_village_id', $management->wilayah_id),
                                default => $workQuery->whereRaw('1 = 0'),
                            };
                        })
                            ->orWhereDoesntHave('memberProfile.workData');
                    });
            });
    }
}
