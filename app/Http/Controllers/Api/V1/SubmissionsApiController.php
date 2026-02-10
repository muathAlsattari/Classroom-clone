<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionsApiController extends Controller
{
    /**
     * Get user submissions.
     */
    public function index()
    {
        $submissions = Auth::user()->submissions()
            ->with('classwork', 'user')
            ->paginate(10);

        return response()->json($submissions);
    }

    /**
     * Store a new submission.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'classwork_id' => ['required', 'exists:classworks,id'],
            'content' => ['required', 'string'],
            'type' => ['nullable', 'string'],
        ]);

        $submission = Auth::user()->submissions()->create($validated);

        return response()->json([
            'message' => 'Submission created successfully',
            'data' => $submission,
        ]);
    }

    /**
     * Show a specific submission.
     */
    public function show(Submission $submission)
    {
        $this->authorize('view', [$submission]);

        return response()->json($submission->load('classwork', 'user'));
    }

    /**
     * Update a submission.
     */
    public function update(Request $request, Submission $submission)
    {
        $this->authorize('update', [$submission]);

        $validated = $request->validate([
            'content' => ['required', 'string'],
            'type' => ['nullable', 'string'],
        ]);

        $submission->update($validated);

        return response()->json([
            'message' => 'Submission updated successfully',
            'data' => $submission,
        ]);
    }

    /**
     * Delete a submission.
     */
    public function destroy(Submission $submission)
    {
        $this->authorize('delete', [$submission]);

        $submission->delete();

        return response()->json(['message' => 'Submission deleted successfully']);
    }
}
