<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendWelcomeEmail implements ShouldQueue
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
public function handle(UserRegistered $event)
    {
        Mail::to($event->user->email)->send(new TestMail([
            'email'   => $event->user->email,
            'name'    => $event->user->name,
            'address' => 'Not provided'
        ]));
    }

    
}
