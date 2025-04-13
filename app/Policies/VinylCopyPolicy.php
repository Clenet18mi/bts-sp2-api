<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VinylCopy;
use Illuminate\Auth\Access\HandlesAuthorization;

class VinylCopyPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return $user->can('vinyls-copy-view-any');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\VinylCopy  $vinylCopy
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, VinylCopy $vinylCopy)
    {
        return $user->can('vinyls-copy-read');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->can('vinyls-copy-create');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\VinylCopy  $vinylCopy
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, VinylCopy $vinylCopy)
    {
        return $user->can('vinyls-copy-update');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\VinylCopy  $vinylCopy
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, VinylCopy $vinylCopy)
    {
        return $user->can('vinyls-copy-delete');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\VinylCopy  $vinylCopy
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, VinylCopy $vinylCopy)
    {
        return $user->can('vinyls-copy-restore');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\VinylCopy  $vinylCopy
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, VinylCopy $vinylCopy)
    {
        return $user->can('vinyls-copy-force-delete');
    }
}
