<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClassroomResource;
use App\Models\Classroom;
use Illuminate\Auth\Middleware\Authorize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ClassroomsApiController extends Controller
{
    /**
     * Display a listing of the classrooms.
     */
    public function index()
    {
        $classrooms = Auth()->user()->classrooms()
            ->active()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return ClassroomResource::collection($classrooms);
    }

    /**
     * Store a newly created classroom.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'section' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'room' => ['required', 'string', 'max:255'],
        ]);

        $validated['code'] = Str::random(8);
        $validated['user_id'] = Auth::id();

        $classroom = Classroom::create($validated);
        $classroom->join(Auth::id(), 'teacher');

        return new ClassroomResource($classroom);
    }

    /**
     * Display the specified classroom.
     */
    public function show(Classroom $classroom)
    {
        $this->authorize('view', [$classroom]);

        return new ClassroomResource($classroom);
    }

    /**
     * Update the specified classroom.
     */
    public function update(Request $request, Classroom $classroom)
    {
        $this->authorize('update', [$classroom]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'section' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'room' => ['required', 'string', 'max:255'],
        ]);

        $classroom->update($validated);

        return new ClassroomResource($classroom);
    }

    /**
     * Remove the specified classroom.
     */
    public function destroy(Classroom $classroom)
    {
        $this->authorize('delete', [$classroom]);

        $classroom->delete();

        return response()->json(['message' => 'Classroom deleted successfully']);
    }

    /**
     * Get classroom members.
     */
    public function getMembers(Classroom $classroom)
    {
        $this->authorize('view', [$classroom]);

        $teachers = $classroom->teachers()->get();
        $students = $classroom->students()->get();

        return response()->json([
            'teachers' => $teachers,
            'students' => $students,
        ]);
    }

    /**
     * Remove user from classroom.
     */
    public function removeUser(Request $request, Classroom $classroom)
    {
        $this->authorize('delete', [$classroom]);

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        if ($validated['user_id'] == $classroom->user_id) {
            return response()->json(['error' => 'Cannot remove classroom owner'], 403);
        }

        $classroom->users()->detach($validated['user_id']);

        return response()->json(['message' => 'User removed successfully']);
    }
}
