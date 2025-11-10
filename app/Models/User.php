<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\HasUserWilayahScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, HasRoles, HasUserWilayahScope, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'hp',
        'nik',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Override syncRoles untuk validasi permission
     */
    public function syncRoles(...$roles): static
    {
        $authUser = \Illuminate\Support\Facades\Auth::user();

        // Skip validation jika dipanggil dari console/seeder
        if (! $authUser || app()->runningInConsole()) {
            return parent::syncRoles(...$roles);
        }

        // Validasi setiap role yang akan di-assign
        $roleNames = collect($roles)->flatten()->map(function ($role) {
            return is_string($role) ? $role : $role->name;
        });

        foreach ($roleNames as $roleName) {
            if (! $authUser->can('assignRole', [$this, $roleName])) {
                throw new \Illuminate\Auth\Access\AuthorizationException(
                    "Anda tidak memiliki izin untuk assign role '{$roleName}' ke user ini."
                );
            }
        }

        return parent::syncRoles(...$roles);
    }

    /**
     * Override assignRole untuk validasi permission
     */
    public function assignRole(...$roles): static
    {
        $authUser = \Illuminate\Support\Facades\Auth::user();

        // Skip validation jika dipanggil dari console/seeder
        if (! $authUser || app()->runningInConsole()) {
            return parent::assignRole(...$roles);
        }

        // Validasi setiap role yang akan di-assign
        $roleNames = collect($roles)->flatten()->map(function ($role) {
            return is_string($role) ? $role : $role->name;
        });

        foreach ($roleNames as $roleName) {
            if (! $authUser->can('assignRole', [$this, $roleName])) {
                throw new \Illuminate\Auth\Access\AuthorizationException(
                    "Anda tidak memiliki izin untuk assign role '{$roleName}' ke user ini."
                );
            }
        }

        return parent::assignRole(...$roles);
    }

    public function memberProfile()
    {
        return $this->hasOne(MemberProfile::class, 'user_id');
    }

    public function managements()
    {
        return $this->hasMany(Management::class, 'user_id');
    }

    public function management()
    {
        return $this->hasOne(Management::class, 'user_id');
    }

    public function profileSubmissions()
    {
        return $this->hasMany(ProfileSubmission::class, 'user_id');
    }

    public function latestProfileSubmission()
    {
        return $this->hasOne(ProfileSubmission::class, 'user_id')
            ->where('type', 'profile_complete')
            ->latestOfMany('submitted_at');
    }

    public function ktaCards()
    {
        return $this->hasMany(KtaCard::class, 'user_id');
    }

    public function activeKtaCard()
    {
        return $this->hasOne(KtaCard::class, 'user_id')
            ->where('status', 'active')
            ->latest();
    }

    /**
     * Check if user has member role (not admin)
     */
    public function isMember(): bool
    {
        return $this->hasRole('member') || ! $this->hasRole('super_admin');
    }

    /**
     * Get the current profile submission status for this user
     */
    public function getProfileSubmissionStatus(): ?string
    {
        $submission = $this->latestProfileSubmission;

        return $submission ? $submission->status : null;
    }

    /**
     * Check if user needs to complete profile
     */
    public function needsProfileCompletion(): bool
    {
        // No submission exists
        if (! $this->profileSubmissions()->exists()) {
            return true;
        }

        $latestSubmission = $this->latestProfileSubmission;

        // If rejected, needs to complete again
        if ($latestSubmission && $latestSubmission->status === 'rejected') {
            return true;
        }

        return false;
    }

    /**
     * Check if profile submission is pending
     */
    public function hasSubmissionPending(): bool
    {
        $latestSubmission = $this->latestProfileSubmission;

        return $latestSubmission && in_array($latestSubmission->status, ['pending', 'partial']);
    }

    /**
     * Check if profile_complete submission is pending (blocks dashboard access)
     */
    public function hasProfileCompletePending(): bool
    {
        $latestSubmission = $this->latestProfileSubmission;

        return $latestSubmission
            && $latestSubmission->type === 'profile_complete'
            && in_array($latestSubmission->status, ['pending', 'partial']);
    }

    /**
     * Check if profile_update submission is pending (allows dashboard access)
     */
    public function hasProfileUpdatePending(): bool
    {
        $latestSubmission = $this->latestProfileSubmission;

        return $latestSubmission
            && $latestSubmission->type === 'profile_update'
            && $latestSubmission->status === 'pending';
    }

    /**
     * Check if profile is approved and user can access dashboard
     */
    public function canAccessDashboard(): bool
    {
        $latestSubmission = $this->latestProfileSubmission;

        return $latestSubmission && $latestSubmission->status === 'approved';
    }
}
