<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Auth\Middleware\Authorize;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ClassroomPeopleController extends Controller
{
    public function index(Classroom $classroom)
    {
        return view('classroom.people',compact('classroom'));
    }

    public function destroy(Request $request , Classroom $classroom)
    {
        $this->authorize('delete', [$classroom]);
        $user_id=$request->input('user_id');
        $request->validate([
            'user_id'=>'required'
        ]);

       if ($user_id == $classroom->user_id) {
        session()->flash('dd','cannot remove user!');
        return redirect()->route('classrooms.people',$classroom->id);
       // ->with('error','cannot remove user!');
       }
        $classroom->users()->detach($user_id);
        return redirect(route('classrooms.people',$classroom->id))
        ->with('success',__('User removed!'));
    }
}
