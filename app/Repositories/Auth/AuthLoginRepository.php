<?php

namespace App\Repositories\Auth;

use App\Models\User;
use App\interfaces\Auth\AuthLoginInterface;

class AuthLoginRepository implements AuthLoginInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function methodLoginInterface($data)
    {
        try {
            $user = User::where('email', $data['login'])
                ->orWhere('phone', $data['login'])->first();
            if (!$user || !password_verify($data['password'], $user->password)) {
                return null;
            } else {
                return $user;
            }
        } catch (\Exception $error) {
            return $error->getMessage();
        }
    }
}
