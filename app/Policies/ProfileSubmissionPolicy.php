<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ProfileSubmission;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProfileSubmissionPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ProfileSubmission');
    }

    public function view(AuthUser $authUser, ProfileSubmission $profileSubmission): bool
    {
        return $authUser->can('View:ProfileSubmission');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ProfileSubmission');
    }

    public function update(AuthUser $authUser, ProfileSubmission $profileSubmission): bool
    {
        return $authUser->can('Update:ProfileSubmission');
    }

    public function delete(AuthUser $authUser, ProfileSubmission $profileSubmission): bool
    {
        return $authUser->can('Delete:ProfileSubmission');
    }

    public function restore(AuthUser $authUser, ProfileSubmission $profileSubmission): bool
    {
        return $authUser->can('Restore:ProfileSubmission');
    }

    public function forceDelete(AuthUser $authUser, ProfileSubmission $profileSubmission): bool
    {
        return $authUser->can('ForceDelete:ProfileSubmission');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ProfileSubmission');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ProfileSubmission');
    }

    public function replicate(AuthUser $authUser, ProfileSubmission $profileSubmission): bool
    {
        return $authUser->can('Replicate:ProfileSubmission');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ProfileSubmission');
    }

}