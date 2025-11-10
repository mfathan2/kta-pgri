<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Management extends Model
{
    use HasFactory;

    protected $table = 'managements';

    protected $fillable = [
        'user_id', 'role_id', 'wilayah_type', 'wilayah_id', 'periode',
    ];

    protected $appends = ['role_name'];

    /**
     * Get role name for form
     */
    public function getRoleNameAttribute(): ?string
    {
        return $this->role?->name;
    }

    /**
     * Set role name from form
     */
    public function setRoleNameAttribute(?string $value): void
    {
        $this->attributes['role_name'] = $value;
    }

    protected static function boot()
    {
        parent::boot();

        // Auto-set role_id from user and assign role when creating/updating
        static::saving(function ($management) {
            if ($management->user_id) {
                $user = User::find($management->user_id);

                if ($user && isset($management->attributes['role_name'])) {
                    $roleName = $management->attributes['role_name'];

                    // SECURITY: Validasi apakah auth user bisa assign role ini
                    $authUser = \Illuminate\Support\Facades\Auth::user();
                    if ($authUser && ! $authUser->can('assignRole', [\App\Models\Management::class, $roleName])) {
                        throw new \Illuminate\Auth\Access\AuthorizationException(
                            "Anda tidak memiliki izin untuk assign role '{$roleName}'."
                        );
                    }

                    // Get role by name
                    $role = \Spatie\Permission\Models\Role::where('name', $roleName)->first();

                    if ($role) {
                        // Set role_id
                        $management->role_id = $role->id;

                        // Sync role to user (replace existing roles)
                        $user->syncRoles([$roleName]);
                    }

                    // Remove temporary attribute
                    unset($management->attributes['role_name']);
                } elseif ($user && ! $management->role_id) {
                    // Fallback: get role from user's existing role
                    $userRole = $user->roles->first();
                    if ($userRole) {
                        $management->role_id = $userRole->id;
                    }
                }
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class, 'wilayah_id');
    }

    public function regency()
    {
        return $this->belongsTo(Regency::class, 'wilayah_id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'wilayah_id');
    }

    public function village()
    {
        return $this->belongsTo(Village::class, 'wilayah_id');
    }

    /**
     * Get the wilayah based on wilayah_type
     */
    public function wilayah()
    {
        return match ($this->wilayah_type) {
            'provinsi' => $this->province,
            'kabupaten' => $this->regency,
            'kecamatan' => $this->district,
            'desa' => $this->village,
            default => null,
        };
    }
}
