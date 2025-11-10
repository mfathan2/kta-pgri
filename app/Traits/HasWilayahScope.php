<?php

namespace App\Traits;

use App\Models\Management;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait HasWilayahScope
{
    /**
     * Apply wilayah scope based on authenticated user's management role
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

        // Filter based on wilayah_type
        return match ($management->wilayah_type) {
            'provinsi' => $query->whereHas('workData', function ($q) use ($management) {
                $q->where('work_province_id', $management->wilayah_id);
            }),
            'kabupaten' => $query->whereHas('workData', function ($q) use ($management) {
                $q->where('work_regency_id', $management->wilayah_id);
            }),
            'kecamatan' => $query->whereHas('workData', function ($q) use ($management) {
                $q->where('work_district_id', $management->wilayah_id);
            }),
            'desa' => $query->whereHas('workData', function ($q) use ($management) {
                $q->where('work_village_id', $management->wilayah_id);
            }),
            default => $query->whereRaw('1 = 0'),
        };
    }

    /**
     * Check if authenticated user can access specific member profile
     */
    public static function canAccessProfile(int $profileId): bool
    {
        $user = Auth::user();

        // Super admin can access all
        if ($user->hasRole('super_admin')) {
            return true;
        }

        // Get user's management data
        $management = Management::where('user_id', $user->id)->first();

        if (! $management) {
            return false;
        }

        // Check if profile belongs to user's wilayah
        $profile = self::with('workData')->find($profileId);

        if (! $profile || ! $profile->workData) {
            return false;
        }

        return match ($management->wilayah_type) {
            'provinsi' => $profile->workData->work_province_id === $management->wilayah_id,
            'kabupaten' => $profile->workData->work_regency_id === $management->wilayah_id,
            'kecamatan' => $profile->workData->work_district_id === $management->wilayah_id,
            'desa' => $profile->workData->work_village_id === $management->wilayah_id,
            default => false,
        };
    }
}
