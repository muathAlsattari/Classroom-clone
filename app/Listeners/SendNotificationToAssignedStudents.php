<?php

namespace App\Listeners;

use App\Events\ClassworkCreateEvent;
use App\Notifications\NewClassworkNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendNotificationToAssignedStudents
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
       Notification::send( 
        $event->classwork->users,
        new NewClassworkNotification($event->classwork)
       );
    }
}
