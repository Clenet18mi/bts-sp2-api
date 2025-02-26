<?php

namespace App\Policies;

use App\Models\CarPart;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Auth\Access\Response;

class CarPartsPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('carPart-view-any');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CarPart $carPart): bool
    {
        return $user->hasPermissionTo('carPart-read');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('carPart-create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CarPart $carPart): bool
    {
        return $user->hasPermissionTo('carPart-update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CarPart $carPart): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, CarPart $carPart): bool
    {
        return $user->hasPermissionTo('carPart-restore');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, CarPart $carPart): bool
    {
        return false;
    }
}
