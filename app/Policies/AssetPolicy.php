<?php

namespace App\Policies;

use App\Models\Asset;
use App\Models\User;

class AssetPolicy
{
    /** Determine whether the user can view any assets. */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'super-admin', 'hr', 'file_manager']);
    }

    /** Determine whether the user can view the asset. */
    public function view(User $user, Asset $asset): bool
    {
        return $user->company_id === $asset->company_id && $this->viewAny($user);
    }

    /** Determine whether the user can create assets. */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'super-admin', 'hr', 'file_manager']) && $user->company_id !== null;
    }

    /** Determine whether the user can update the asset. */
    public function update(User $user, Asset $asset): bool
    {
        return $user->company_id === $asset->company_id && $user->hasAnyRole(['admin', 'super-admin', 'hr', 'file_manager']);
    }

    /** Determine whether the user can delete the asset. */
    public function delete(User $user, Asset $asset): bool
    {
        return $user->company_id === $asset->company_id && $user->hasAnyRole(['admin', 'super-admin', 'hr', 'file_manager']);
    }

    /** Determine whether the user can assign the asset. */
    public function assign(User $user, Asset $asset): bool
    {
        return $user->company_id === $asset->company_id && $user->hasAnyRole(['admin', 'super-admin', 'hr', 'file_manager']);
    }

    /** Determine whether the user can unassign the asset. */
    public function unassign(User $user, Asset $asset): bool
    {
        return $this->assign($user, $asset);
    }
}
