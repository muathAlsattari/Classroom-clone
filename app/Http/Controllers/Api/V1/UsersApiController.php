<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsersApiController extends Controller
{
    /**
     * Get current authenticated user.
     */
    public function profile()
    {
        return response()->json(Auth::user());
    }

    /**
     * Update user profile.
     */
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . Auth::id()],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        Auth::user()->update($validated);

        return response()->json([
            'message' => 'Profile updated successfully',
            'data' => Auth::user(),
        ]);
    }

    /**
     * Get user classrooms.
     */
    public function classrooms()
    {
        $classrooms = Auth::user()->classrooms()
            ->active()
            ->paginate(10);

        return response()->json($classrooms);
    }

    /**
     * Get user classworks.
     */
    public function classworks()
    {
        $classworks = Auth::user()->classworks()
            ->with('classroom')
            ->paginate(10);

        return response()->json($classworks);
    }

    /**
     * Get user submissions.
     */
    public function submissions()
    {
        $submissions = Auth::user()->submissions()
            ->with('classwork')
            ->paginate(10);

        return response()->json($submissions);
    }

    /**
     * Search users by name.
     */
    public function search(Request $request)
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'min:2'],
        ]);

        $users = User::where('name', 'like', "%{$validated['query']}%")
            ->paginate(10);

        return response()->json($users);
    }
}
