<?php

namespace App\Services\Auth;

use App\Events\AuthMailEvent;
use App\Events\AuthPhoneEvent;
use App\Models\Otp;
use App\interfaces\Auth\AuthLoginInterface;

class AuthLoginService implements AuthLoginInterface
{
    protected $sentDataFromServiceToRepositoryByInterface; 
    public function __construct(AuthLoginInterface $authLoginInterface)
    {
        $this->sentDataFromServiceToRepositoryByInterface = $authLoginInterface;
    }

    public function methodLoginInterface($data){
        $returnDataRepository = $this->sentDataFromServiceToRepositoryByInterface->methodLoginInterface($data);
        // لم رجعت من ال repository  و الدنيا تمام عند المستخد مدخل ال mail phone و الباسورد صح 
        // المفروض  هنا بقي احدد المستخدم دا مسجل ب ال phone , email 
        // و علي حسب الطريقة ال هوا سجل دخول بيها هبعتلة عليها otp 
        // return $returnDataRepository;
        $otp = rand(100000 , 999999); 
        Otp::create([
            "otp" => $otp,
            "user_id" => $returnDataRepository->id,
            "expires_at" => now()->addMinutes(2),
            "used" => '0',
        ]);
        $is_phone = preg_match('/^[0-9]{10,15}$/' , $data['login']);
        if($is_phone){
            // هيشتغل لما اجيب data auth حقيقيه للاتصال مع ال twilio
            // event(new AuthPhoneEvent($returnDataRepository , $otp));
            return [
                "message" => "sent otp to your phone",
                "otp" => $otp,
            ];
        }else{
            // هيشتغل لم اجيب data حقيقية لل mailtrap
            // event(new AuthMailEvent($returnDataRepository , $otp));
            return [
                "message" => "sent otp to your email",
                "otp" => $otp,
            ];
        }
    }
}
