<?php

namespace App\Listeners;

use App\Events\AuthPhoneEvent;
use App\Services\Auth\AuthOtp\AuthOtpService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class AuthPhoneListener implements ShouldQueue
{
    use InteractsWithQueue;
    /**
     * Create the event listener.
     */
    public function __construct(protected AuthOtpService $authOtpService)
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(AuthPhoneEvent $event): void
    {
        $user = $event->returnDataRepository;
        $otp = $event->otp;
        $this->authOtpService->sendOtpToPhone($user , $otp);
        }
}
