<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClassworkResource;
use App\Models\Classroom;
use App\Models\Classwork;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ClassworksApiController extends Controller
{
    /**
     * Display a listing of classworks.
     */
    public function index(Classroom $classroom)
    {
        $this->authorize('viewAny', [Classwork::class, $classroom]);

        $classworks = $classroom->classworks()
            ->with('topic', 'user')
            ->search(request())
            ->latest('published_at')
            ->paginate(10);

        return ClassworkResource::collection($classworks);
    }

    /**
     * Store a newly created classwork.
     */
    public function store(Request $request, Classroom $classroom)
    {
        $this->authorize('create', [Classwork::class, $classroom]);

        $type = $request->input('type', Classwork::TYPE_ASSIGNEMNT);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:question,material,assignment'],
            'topic_id' => ['nullable', 'exists:topics,id'],
            'published_at' => ['nullable', 'date'],
            'options.grade' => [Rule::requiredIf(fn() => $type == 'assignment'), 'numeric', 'min:0'],
            'options.due' => ['nullable', 'date'],
            'students' => ['nullable', 'array'],
            'students.*' => ['exists:users,id'],
        ]);

        try {
            DB::beginTransaction();

            $validated['user_id'] = Auth::id();
            $validated['classroom_id'] = $classroom->id;

            $classwork = Classwork::create($validated);

            if ($request->has('students')) {
                $classwork->users()->attach($request->input('students'));
            }

            DB::commit();

            return new ClassworkResource($classwork);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified classwork.
     */
    public function show(Classroom $classroom, Classwork $classwork)
    {
        $this->authorize('view', [$classwork]);

        return new ClassworkResource($classwork->load('comments.user', 'submissions'));
    }

    /**
     * Update the specified classwork.
     */
    public function update(Request $request, Classroom $classroom, Classwork $classwork)
    {
        $this->authorize('update', [$classwork]);

        $type = $classwork->type;

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['nullable', 'in:question,material,assignment'],
            'topic_id' => ['nullable', 'exists:topics,id'],
            'published_at' => ['nullable', 'date'],
            'options.grade' => [Rule::requiredIf(fn() => $type == 'assignment'), 'numeric', 'min:0'],
            'options.due' => ['nullable', 'date'],
            'students' => ['nullable', 'array'],
            'students.*' => ['exists:users,id'],
        ]);

        $classwork->update($validated);

        if ($request->has('students')) {
            $classwork->users()->sync($request->input('students'));
        }

        return new ClassworkResource($classwork);
    }

    /**
     * Remove the specified classwork.
     */
    public function destroy(Classroom $classroom, Classwork $classwork)
    {
        $this->authorize('delete', [$classwork]);

        try {
            DB::beginTransaction();

            $classwork->comments()->delete();
            $classwork->submissions()->delete();
            $classwork->users()->detach();
            $classwork->delete();

            DB::commit();

            return response()->json(['message' => 'Classwork deleted successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get classwork submissions.
     */
    public function getSubmissions(Classroom $classroom, Classwork $classwork)
    {
        $this->authorize('view', [$classwork]);

        $submissions = $classwork->submissions()->with('user')->paginate(10);

        return response()->json($submissions);
    }
}
