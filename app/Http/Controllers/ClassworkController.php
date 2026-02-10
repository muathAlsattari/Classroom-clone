<?php

namespace App\Http\Controllers;

use App\Events\ClassworkCreateEvent;
use App\Models\Classroom;
use App\Models\Classwork;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;

class ClassworkController extends Controller
{
    protected function getType($request)
    {
        $type = $request->query('type');

        $allowed_type = [Classwork::TYPE_ASSIGNEMNT, Classwork::TYPE_MATERIAL, Classwork::TYPE_QUSETION];

        if (!in_array($type, $allowed_type)) {
            $type = Classwork::TYPE_ASSIGNEMNT;
        }
        return $type;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, Classroom $classroom)
    {
        //$this->authorize('viewAny',[Classwork::class,$classroom]);
        $classworks = $classroom->classworks()
            //->whereExists(DB::table('classwork_user')->where('user_id','=',Auth::id()))            
            ->with('topic')
            ->search($request)
            ->latest('published_at')
            ->paginate(5);

            // dd($classworks);

        $search = $request->search ?? null;

        return view('classwork.index', [
            'classroom' => $classroom,
            'classworks' => $classworks,
            'search' => $search
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request, Classroom $classroom)
    {
        //$this->authorize('create',[Classwork::class,$classroom]);

        $type = $this->getType($request);
        $classwork = new Classwork();
        return view('classwork.create', compact('classroom', 'type', 'classwork'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Classroom $classroom)
    {
        //$this->authorize('create',[Classwork::class,$classroom]);

       
        $type = $this->getType($request);

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['nullable', 'in:question,material,assignment'],
            'options.grade' => [Rule::requiredIf(fn() => $type == 'assignment'), 'numeric', 'min:0'],
            'options.due' => ['nullable', 'date', 'after:published_at'],
        ]);

        $request->merge([
            'user_id' => Auth::id(),

        ]);
        try {
        
            DB::beginTransaction();
            // $data = [
            //     'user_id' => Auth::id(),
            //     'type' => $type,
            //     'title'=>$request->input('title'),
            //     'description'=>$request->input('description'),
            //     'topic_id'=>$request->input('topic_id'),
            //     'published_at'=>$request->input('published_at') ?? now()->format('Y-m-d'),
            //     'options'=> [
            //         'grade'=>$request->input('grade'),
            //         'due'=>$request->input('due')
            //     ],
            // ];
            // dd($data);
            $classwork = $classroom->classworks()->create($request->all());

            $classwork->users()->attach($request->input('students'));
            
            // $classwork->topic
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', __($e->getMessage()));
            return back()->with('error', __($e->getMessage()));
        }
        
       // ClassworkCreateEvent::dispatch($classwork);
        event(new ClassworkCreateEvent($classwork));


        return redirect(route('classrooms.classworks.index', $classroom->id))
            ->with('success', __('Classwork created!'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Classroom $classroom, Classwork $classwork)
    {
        $this->authorize('view', [$classwork]);

        //$classwork->load('comments.user');
        $submissions = Auth::user()->submissions()->where('classwork_id', $classwork->id)->get();

        return view('classwork.show', compact('classroom', 'classwork', 'submissions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Classroom $classroom, Classwork $classwork)
    {
        $this->authorize('update', [$classwork]);

        $type = $classwork->type;
        $assigned = $classwork->users()->pluck('id')->toArray();
        return view('classwork.edit', compact('classroom', 'type', 'assigned', 'classwork'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Classroom $classroom, Classwork $classwork)
    {
        $this->authorize('update', [$classwork]);

        $type = $classwork->type;
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['nullable', 'in:question,material,assignment'],
            'options.grade' => [Rule::requiredIf(fn() => $type == 'assignment'), 'numeric', 'min:0'],
            'options.due' => ['nullable', 'date', 'after:published_at'],
        ]);
        $classwork->update($request->all());
        $classwork->users()->sync($request->input('students'));

        return back()
            ->with('success', __('Classwork update!'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( Classroom $classroom, Classwork $classwork)
    {
        $this->authorize('delete', [$classwork]);

        try {
            DB::beginTransaction();

            // delete related data
            $classwork->comments()->delete();
            $classwork->submissions()->delete();
            $classwork->users()->detach();

            // delete the classwork itself
            $classwork->delete();

            DB::commit();

            return redirect(route('classrooms.classworks.index', $classwork->classroom_id))
                ->with('success', __('Classwork deleted!'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', __($e->getMessage()));
        }
    }
}
