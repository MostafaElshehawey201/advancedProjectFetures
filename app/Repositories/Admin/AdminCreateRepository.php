<?php

namespace App\Repositories\Admin;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Interfaces\Admin\AdminCreateInterface;

class AdminCreateRepository implements AdminCreateInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function methodCreateAdminInterface($dataRequest, $adminCreateRequest)
    {
        try {
            $fileName = time() . '_' . $adminCreateRequest->file('image')->getClientOriginalName();
            $path = $adminCreateRequest->file('image')->storeAs('uploads/images', $fileName, 'public');
            $user = User::create([
                "name" => $dataRequest['name'],
                "email" => $dataRequest['email'],
                "phone" => $dataRequest['phone'],
                "address" => $dataRequest['address'] ?? null,
                "image" => $path,
                "role" => "admin",
                "password" => Hash::make($dataRequest['password']),
            ]);
            Admin::create([
                "job_title" => $dataRequest['job_title'] ?? null,
                "user_id" => $user->id,
                "created_by" => Auth::id(),
            ]);
            return "admin account created successfully";
        } catch (\Exception $error) {
            return $error->getMessage();
        }
    }
}
