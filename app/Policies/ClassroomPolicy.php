<?php

namespace App\Policies;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ClassroomPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        
         $dsd= $user->classrooms()
        ->where('classrooms.user_id', '=' , $user->id)
         ->wherePivot('user_id', '=' , $user->id)
          ->exists();


        //  //dd($dsd);
          return $dsd;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Classroom $classroom): bool
    {
        return $classroom->users()
        ->wherePivot('classroom_id', '=' , $classroom->id)
         ->wherePivot('user_id', '=' , $user->id)
         ->exists();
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
    public function update(User $user, Classroom $classroom): bool
    {
         return  $user->classrooms()         
         ->wherePivot('classroom_id','=',$classroom->id)
         ->wherePivot('role','=','teacher')->exists();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Classroom $classroom): bool
    {
         return $classroom->user_id==$user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Classroom $classroom): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Classroom $classroom): bool
    {
        //
    }
}
