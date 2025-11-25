<?php

namespace App\Listeners;

use App\Mail\AuthOtpMail;
use App\Events\AuthMailEvent;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class AuthMailListener implements ShouldQueue
{
    use InteractsWithQueue;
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
    public function handle(AuthMailEvent $event): void
    {
        $user = $event->returnDataRepository;
        $otp = $event->otp;
        Mail::to($user->email)->send(new AuthOtpMail($otp));

    }
}
