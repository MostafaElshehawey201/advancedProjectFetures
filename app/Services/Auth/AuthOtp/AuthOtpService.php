<?php

namespace App\Services\Auth\AuthOtp;

use Twilio\Rest\Client;

class AuthOtpService
{
    /**
     * Create a new class instance.
     */
    protected $dataClient;
    protected $from;
    public function __construct()
    {
        $this->dataClient = new Client(
            env('TWILIO_SID'),
            env('TWILIO_TOKEN'),
        );
        $this->from = env('TWILIO_PHONE');
    }

    public function sendOtpToPhone($user , $otp){
        $to = $user->phone;
        $message = "your otp is : " .$otp;
        $this->dataClient->messages->create(
            $to , [
                'from' => $this->from,
                'body'=>$message,
            ]
        ); 
    }
}
