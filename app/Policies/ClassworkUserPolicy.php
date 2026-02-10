<?php

namespace App\Policies;

use App\Models\Classwork;
use App\Models\ClassworkUser;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ClassworkUserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user, Classwork $classwork): bool
    {
        // return $user->classworks()
        // ->wherePivot('classwork_id','=',$classwork->id)
        // ->wherePivot('user_id','=',$user->id)
        // ->exists();

    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ClassworkUser $classworkUser): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        //
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ClassworkUser $classworkUser): bool
    {
        //
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ClassworkUser $classworkUser): bool
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ClassworkUser $classworkUser): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ClassworkUser $classworkUser): bool
    {
        //
    }
}
