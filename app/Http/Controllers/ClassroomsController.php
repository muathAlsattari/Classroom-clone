<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClassroomRequset;
use App\Models\Classroom;
use App\Models\ClassworkUser;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Mockery\Expectation;

class ClassroomsController extends Controller
{

    public function __construct()
    {
        //$this->middleware('subscribed')->only(['create', 'store']);
    }
    public function index()
    {
    
        // $classrooms = Classroom::active()->orderBy('created_at', 'desc')
        // ->get();
        $classrooms = Auth()->user()->classrooms()->active()->orderBy('created_at', 'desc')
           ->paginate(5);

        return view('classroom.index', compact('classrooms'));
    }

    public function create(Classroom $classroom)
    {
        return view('classroom.create', compact('classroom'));
    }

    public function store(ClassroomRequset $request)
    {
        $validated = $request->validated();
        //-1
        // $classroom=new Classroom();
        // $classroom->name = $request->post('name');
        // $classroom->section = $request->post('section');
        // $classroom->subject = $request->post('subject');
        // $classroom->room = $request->post('room');
        // $classroom->code = Str::random(8);
        // $classroom->save();

        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $path = $file->store('/cover', ['disk' => Classroom::$disk]);

            // $request->merge([
            //     'cover_image_path'=>$path,
            // ]);

            $validated['cover_image_path'] = $path;
        }

        // $request->merge([
        //     'code'=>Str::random(8),
        // ]);
        $validated['code'] = Str::random(8);
        $validated['user_id'] = Auth::id();

        //-2
        DB::beginTransaction();
        try {

            $classroom = Classroom::create($validated); //fillable

            $classroom->join(Auth::id(), 'teacher');

            DB::commit();
        } catch (QueryException $e) {
            DB::rollBack();
            return back()
                ->with('errer', $e->getMessage())
                ->withInput();
        }
        //-3
        // $classroom=new Classroom($validated);
        // $classroom->save();

        //-4
        //$classroom=new Classroom();
        //$classroom->fill($request->all())->save();

        //-5
        //$classroom=new Classroom();
        //$classroom->forceFill($request->all())->save();


        session()->flash('success', "Classroom Created");
        return redirect(route('classrooms.index'));
        //->with('success',"Classroom Created");

    }

    public function show(Classroom $classroom)
    {
        $this->authorize('view', [$classroom]);
        
        $streams = $classroom->streams()
            ->where(function ($q) {
                $q->whereIn('classwork_id', function ($sub) {
                    $sub->select('classwork_id')
                        ->from('classwork_user')
                        ->where('user_id', Auth::id());
                })
                ->orWhereIn('classwork_id', function ($sub) {
                    $sub->select('id')
                        ->from('classworks')
                        ->where('user_id', Auth::id());
                });
            })
            ->latest('created_at')
            ->paginate(5);
        //dd(Auth::id());
        $invitation_link = URL::signedRoute('classrooms.join', ['classroom' => $classroom->id, 'code' => $classroom->code]);
        return view('classroom.show', compact('classroom', 'invitation_link', 'streams'));
    }
    
    public function edit(Classroom $classroom)
    {
        $this->authorize('update', [$classroom]);

        // $classroom = Classroom::findOrFail($id);
        return view('classroom.edit', compact('classroom'));
    }

    public function update(ClassroomRequset $request, Classroom $classroom)
    {
        $this->authorize('update', [$classroom]);
        //  dd($request->all());
        $validated = $request->validated();

        //$classroom=Classroom::findOrFail($id);
        //-1
        // $classroom->name = $request->post('name');
        // $classroom->section = $request->post('section');
        // $classroom->subject = $request->post('subject');
        // $classroom->room = $request->post('room');
        // $classroom->save();

        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $name = $classroom->cover_image_path ?? (Str::random(40) . '.' . $file->getClientOriginalExtension());
            $path = $file->storeAs('/cover', basename($name), ['disk' => Classroom::$disk]);

            // $request->merge([
            //     'cover_image_path'=>$path,
            // ]);
            $validated['cover_image_path'] = $path;
        }
        //-2
        $classroom->update($validated);

        //-3
        //$classroom->fill($request->all())->save();
        session()->flash('success', __("Classroom Updated"));

        return redirect(route('classrooms.index'));
        //->with('success',"Classroom Updated");
    }

    public function destroy(Classroom $classroom)
    {
        $this->authorize('delete', [$classroom]);
        //Classroom::destroy($id);
        // $classroom=Classroom::findOrFail($id);
        $classroom->delete();



        session()->flash('success', __("Classroom Deleted"));

        return redirect(route('classrooms.index'));
        //->with('success',"Classroom Deleted");
    }

    public function trashed()
    {
        $classrooms = Classroom::onlyTrashed()
            ->latest('deleted_at')
            ->get();

        return view('classroom.trashed', compact('classrooms'));
    }

    public function restore($id)
    {
        $classroom = Classroom::onlyTrashed()->findOrFail($id);
        $classroom->restore();

        return redirect(route('classrooms.index'))
            ->with('success', __("Classroom ({$classroom->name}) Restore"));
    }

    public function forceDelete($id)
    {
        $classroom = Classroom::withTrashed()->findOrFail($id);
        $classroom->forceDelete();

        if ($classroom->cover_image_path != null && Storage::disk(Classroom::$disk)->exists($classroom->cover_image_path)) {
            Storage::disk(Classroom::$disk)->delete($classroom->cover_image_path);
        }

        return redirect(route('classrooms.trashed'))
            ->with('success', __("Classroom ({$classroom->name}) delete forever!"));
    }
}
