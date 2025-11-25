<?php

namespace App\Services\Admin;

use App\Interfaces\Admin\AdminCreateInterface;

class AdminCreateService implements AdminCreateInterface
{
    /**
     * Create a new class instance.
     */
    protected $sentDataFromServiceToRepositoryByInterface; 
    public function __construct(AdminCreateInterface $adminCreateInterface)
    {
        $this->sentDataFromServiceToRepositoryByInterface = $adminCreateInterface;
    }

    public function methodCreateAdminInterface($dataRequest , $adminCreateRequest){
        $returnDataFromRepository = $this->sentDataFromServiceToRepositoryByInterface->methodCreateAdminInterface($dataRequest , $adminCreateRequest);
        return $returnDataFromRepository;
    }
}
