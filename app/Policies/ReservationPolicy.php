<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReservationPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->can('reservation-view-any');
    }

    public function view(User $user, User $model)
    {
        return $user->can('reservation-read');
    }

    public function create(User $user)
    {
        return $user->can('reservation-create');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, User $model)
    {
        return $user->can('reservation-update');
    }

    public function delete(User $user)
    {
        return $user->can('reservation-delete');
    }

    public function restore(User $user, User $model)
    {
        return $user->can('reservation-restore');
    }
    public function forceDelete(User $user, User $model)
    {
        return $user->can('reservation-force-delete');
    }
}
