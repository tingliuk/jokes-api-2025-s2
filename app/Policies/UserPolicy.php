<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Summary of viewAny
     * @param \App\Models\User $authUser
     */
    public function viewAny(User $authUser)
    {
        return $authUser->hasPermissionTo('user-list');
    }
    /**
     * Summary of view
     * @param \App\Models\User $authUser
     * @param \App\Models\User $targetUser
     */

    public function view(User $authUser, User $targetUser)
    {
        return $authUser->hasPermissionTo('user-show');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $authUser)
    {
        
        if ($authUser->hasRole('staff')) {
            return $authUser->hasPermissionTo('user-add');
        }

        return $authUser->hasPermissionTo('user-add');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $authUser, User $targetUser)
    {
        if ($authUser->hasRole('staff') && !$targetUser->hasRole('client') && $authUser->id !== $targetUser->id) {
            return false; //staff can edit only client or themselves
        }

        return $authUser->hasPermissionTo('user-edit');
    }

    /**
     * Summary of delete
     * @param \App\Models\User $authUser
     * @param \App\Models\User $targetUser
     */
    public function delete(User $authUser, User $targetUser)
    {
        if ($authUser->id === $targetUser->id) {
            return false; // user cannot delete themselves
        }

        if ($authUser->hasRole('staff') && !$targetUser->hasRole('client')) {
            return false; // staff can only delete client
        }

        return $authUser->hasPermissionTo('user-delete');
    }

    /**
     * Show all soft deleted Users
     */
    public function viewTrash(User $authUser)
    {
        return $authUser->hasPermissionTo('user-trash-view');
    }

    /**
     * Restore one user from trash.
     */
    public function restore(User $authUser, User $targetUser)
    {
        return $authUser->hasPermissionTo('user-trash-recover(one)');
    }

    /**
     * Permanently delete one user from trash.
     */
    public function forceDelete(User $authUser, User $targetUser)
    {
        if ($authUser->id === $targetUser->id) {
            return false; // can not permanently delete themselves
        }

        return $authUser->hasPermissionTo('user-trash-remove(one)');
    }
    /**
     * Restore all users from trash.
     */
    public function restoreAll(User $authUser)
    {
        return $authUser->hasPermissionTo('user-trash-restore(all)');
    }

    /**
     * Permanently delete all users from trash.
     */
    public function emptyAll(User $authUser)
    {
        return $authUser->hasPermissionTo('user-trash-empty(all)');
    }
}
