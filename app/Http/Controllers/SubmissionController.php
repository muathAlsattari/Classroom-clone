<?php

namespace App\Http\Controllers;

use App\Models\Classwork;
use App\Models\ClassworkUser;
use App\Models\Submission;
use App\Rules\ForbiddenFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class SubmissionController extends Controller
{
    public function store(Request $request, Classwork $classwork)
    {
        $request->validate([
            'files' => ['required','array'],
            'files.*' => ['required', 'file', new ForbiddenFile('text/x-php', 'application/x-httpd-php', 'application/x-msdownload')]
        ]);
        $exists = $classwork->users()->where('id', Auth::id())->exists();
        if (!$exists) {
            abort(403);
        }

        DB::beginTransaction();


      
            try {
                $data=[];
                foreach ($request->file('files') as $file) {
                    $data[]=[
                        
                        'classwork_id' => $classwork->id,
                        'content' => $file->store("submission/{$classwork->id}"),
                        'type' => 'file',
                        
                    ];
                }
               

                Auth::user()->submissions()->createMany($data);

                ClassworkUser::where([
                    'user_id' => Auth::id(),
                    'classwork_id' => $classwork->id,
                ])->update([
                    'status' => 'submitted',
                    'submitted_at' => now(),
                ]);
                DB::commit();
            } catch (Throwable $th) {
                DB::rollBack();
                return back()->with('erorr', __($th->getMessage()));
            };
            return back()->with('success', __('work submitted'));
    }

    public function file(Submission $submission){
        return response()->file(storage_path('app/'.$submission->content));
    }
}
