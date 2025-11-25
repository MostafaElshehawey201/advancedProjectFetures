<?php

namespace App\Repositories\Auth\AuthOtp;

use App\Models\Otp;
use App\Interfaces\Auth\AuthVerifyOtpInterface;

class AuthVerifyOtpRepository implements AuthVerifyOtpInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function methodVerifyOtpInterface($data)
    {
        try {
            $otpUserInput = $data['otp'];
            $otpDataBase = Otp::where('otp', $otpUserInput)->first();
            $user = $otpDataBase?->User;   // $user = Otp::where('user_id' , $otpDataBase->user_id)->with('User')->first();
            if (!$otpDataBase) {
                return null;
            } else {
                if($otpDataBase->expires_at < now()){
                    $otpDataBase->delete();
                    return "OTP has expired";
                }else{
                    $token = $user->createToken('auth_token' )->plainTextToken;
                    return $token;
                }
            }
        } catch (\Exception $error) {
            return $error->getMessage();
        }
    }
}
