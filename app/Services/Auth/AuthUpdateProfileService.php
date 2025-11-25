<?php

namespace App\Services\Auth;

use App\Interfaces\Auth\AuthUpdateProfileInterface;

class AuthUpdateProfileService implements AuthUpdateProfileInterface
{
    /**
     * Create a new class instance.
     */
    protected $sentDataFromServiceToRepositoryByInterface;
    public function __construct(AuthUpdateProfileInterface $authUpdateProfileInterface)
    {
        $this->sentDataFromServiceToRepositoryByInterface = $authUpdateProfileInterface;
    }

    public function methodUpdateProfileInterface($dataRequest , $authUpdateProfileRequest , $id){
        $returnDataFromRepository = $this->sentDataFromServiceToRepositoryByInterface->methodUpdateProfileInterface($dataRequest , $authUpdateProfileRequest , $id);
        return $returnDataFromRepository;
    }
}
