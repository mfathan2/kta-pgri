<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\WorkLocation;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class WorkLocationPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:WorkLocation');
    }

    public function view(AuthUser $authUser, WorkLocation $workLocation): bool
    {
        return $authUser->can('View:WorkLocation');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:WorkLocation');
    }

    public function update(AuthUser $authUser, WorkLocation $workLocation): bool
    {
        return $authUser->can('Update:WorkLocation');
    }

    public function delete(AuthUser $authUser, WorkLocation $workLocation): bool
    {
        return $authUser->can('Delete:WorkLocation');
    }

    public function restore(AuthUser $authUser, WorkLocation $workLocation): bool
    {
        return $authUser->can('Restore:WorkLocation');
    }

    public function forceDelete(AuthUser $authUser, WorkLocation $workLocation): bool
    {
        return $authUser->can('ForceDelete:WorkLocation');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:WorkLocation');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:WorkLocation');
    }

    public function replicate(AuthUser $authUser, WorkLocation $workLocation): bool
    {
        return $authUser->can('Replicate:WorkLocation');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:WorkLocation');
    }
}
