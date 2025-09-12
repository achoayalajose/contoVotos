<?php

namespace App\Policies;

use App\Models\Acta;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ActaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('tecnico');
//        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Acta $acta): bool
    {
      return $user->hasRole('admin');
//        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
      return $user->hasRole('admin') || $user->hasRole('tecnico');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Acta $acta): bool
    {
      return $user->hasRole('admin') || $user->hasRole('tecnico');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Acta $acta): bool
    {
      return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Acta $acta): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Acta $acta): bool
    {
        return false;
    }
}
