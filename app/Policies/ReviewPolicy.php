<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReviewPolicy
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
        return $user->can('review-view-any');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Review  $rate
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Review $rate)
    {
        return $user->can('review-read');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->can('review-create');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Review  $rate
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Review $rate)
    {
        return $user->can('review-update');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Review  $rate
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Review $rate)
    {
        return $user->can('review-delete');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Review  $rate
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Review $rate)
    {
        return $user->can('review-restore');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Review  $rate
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Review $rate)
    {
        return $user->can('review-force-delete');
    }
}
