<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\KtaCard;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class KtaCardPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:KtaCard');
    }

    public function view(AuthUser $authUser, KtaCard $ktaCard): bool
    {
        return $authUser->can('View:KtaCard');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:KtaCard');
    }

    public function update(AuthUser $authUser, KtaCard $ktaCard): bool
    {
        return $authUser->can('Update:KtaCard');
    }

    public function delete(AuthUser $authUser, KtaCard $ktaCard): bool
    {
        return $authUser->can('Delete:KtaCard');
    }

    public function restore(AuthUser $authUser, KtaCard $ktaCard): bool
    {
        return $authUser->can('Restore:KtaCard');
    }

    public function forceDelete(AuthUser $authUser, KtaCard $ktaCard): bool
    {
        return $authUser->can('ForceDelete:KtaCard');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:KtaCard');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:KtaCard');
    }

    public function replicate(AuthUser $authUser, KtaCard $ktaCard): bool
    {
        return $authUser->can('Replicate:KtaCard');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:KtaCard');
    }
}
