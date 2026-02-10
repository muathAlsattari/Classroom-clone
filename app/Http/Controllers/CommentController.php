<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request)
    {

        $request->validate([
            'content' => ['required', 'string'],
            'id' => ['required', 'int'],
            'type' => ['required', 'in:classwork,post'],
        ]);


        Auth::user()->comments()->create([
            'commentable_type' => 'App\Models\\' . ucfirst($request->input('type')),
            'commentable_id' => $request->input('id'),
            'content' => $request->input('content'),
            'ip' => $request->ip(),
            'user-agent' => $request->userAgent(),
        ]);
        return back()->with('success', __('comment added'));
    }
}
