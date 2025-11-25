<?php

namespace App\Services\Auth\AuthOtp;

use App\Interfaces\Auth\AuthVerifyOtpInterface;

class AuthVerifyOtpService implements AuthVerifyOtpInterface
{
    /**
     * Create a new class instance.
     */
    protected $sentDataFromServiceToRepositoryByInterface;
    public function __construct(AuthVerifyOtpInterface $authVerifyOtpInterface)
    {
        $this->sentDataFromServiceToRepositoryByInterface = $authVerifyOtpInterface;
    }

    public function methodVerifyOtpInterface($data){
        $returnOtpFromRepository = $this->sentDataFromServiceToRepositoryByInterface->methodVerifyOtpInterface($data);
        return $returnOtpFromRepository;
    }
}
