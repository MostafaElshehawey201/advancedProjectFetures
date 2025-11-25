<?php

namespace App\Repositories\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use App\Interfaces\Auth\AuthUpdateProfileInterface;

class AuthUpdateProfileRepository implements AuthUpdateProfileInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function methodUpdateProfileInterface($dataRequest, $authUpdateProfileRequest, $id)
    {
        try {
            $dataUserDatabase  = User::findOrFail($id);
            if ($authUpdateProfileRequest->hasFile('image')) {
                if ($dataUserDatabase->image) {
                    Storage::disk('public')->delete($dataUserDatabase->image);
                } else {
                    $fileName = time() . "_" . $authUpdateProfileRequest->file('image')->getClientOriginalName();
                    $path = $dataUserDatabase->file('image')->storeAs('uploads/images', $fileName, 'public');
                }
            }
            $user = $dataUserDatabase->update([
                "name" => $dataRequest['name'] ?? $dataUserDatabase->name,
                "email" => $dataRequest['email'] ?? $dataUserDatabase->email,
                "phone" => $dataRequest['phone'] ?? $dataUserDatabase->phone,
                "image" => $path ?? null,
                "address" => $dataRequest['address'] ?? $dataUserDatabase->address,
            ]);
            return $user;
        } catch (\Exception $error) {
            return [
                "error message" => $error->getMessage(),
            ];
        }
    }
}
