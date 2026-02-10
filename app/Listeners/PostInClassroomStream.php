<?php

namespace App\Listeners;

use App\Events\ClassworkCreateEvent;
use App\Models\Stream;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Str;

class PostInClassroomStream
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ClassworkCreateEvent $event): void
    {

        
        $classwork=$event->classwork;
       
       
        try {
            //code...

        $content = __(':name posted a new :type: :title', [
            'name'=>$classwork->user->name,
            'type'=>__($classwork->type),
            'title'=>$classwork->title,
        ]);
    } catch (\Exception $th) {
        dd($th->getMessage());
    }
        //dd($content);

       Stream::create([
        'id'=>Str::uuid(),
        'user_id'=>$classwork->user_id,
        'classroom_id'=>$classwork->classroom_id,
        'classwork_id'=>$classwork->id,
        'content'=>$content,
        'link'=>route('classrooms.classworks.show',[
            $classwork->classroom_id,
            $classwork->id,
        ]),
       ]);
      

    }
}
