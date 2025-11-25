<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\AdminCreateRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AuthUpdateProfileRequest;
use App\Services\Auth\AuthLoginService;
use App\Http\Requests\AuthVerifyOtpRequest;
use App\Services\Admin\AdminCreateService;
use App\Services\Auth\AuthOtp\AuthVerifyOtpService;
use App\Services\Auth\AuthUpdateProfileService;

class AuthController extends Controller
{
    public function __construct(protected AuthLoginService $authLoginService, protected  AuthVerifyOtpService $auth_verify_otp_service, protected AuthUpdateProfileService $auth_update_profile_service , protected AdminCreateService $admin_create_service) {}


    public function mo(Request $request){
        return response()->json([
            "data" => $request,
        ]);
    }

    public function login(AuthLoginRequest $authLoginRequest)
    {
        $dataRequest = $authLoginRequest->validated();
        $returnDataService = $this->authLoginService->methodLoginInterface($dataRequest);
        if ($returnDataService == null) {
            return response()->json([
                "message" => "the credentials are not correct",
            ], 401);
        } else {
            return response()->json([
                "data" => $returnDataService,
            ], 201);
        }
    }

    public function verify_otp(AuthVerifyOtpRequest $authVerifyOtpRequest)
    {
        $otpVerify = $authVerifyOtpRequest->validated();
        $returnDataFromService = $this->auth_verify_otp_service->methodVerifyOtpInterface($otpVerify);
        return response()->json([
            "token" => $returnDataFromService,
        ], 201);
    }

    public function profile()
    {
        $user = Auth::user();
        return response()->json([
            "data" => $user,
        ], 200);
    }

    public function editProfile($id)
    {
        $dataUser = User::findOrFail($id);
        return response()->json([
            "message" => "edit profile",
            "data" => $dataUser,
        ], 200);
    }

    public function updateProfile(AuthUpdateProfileRequest $authUpdateProfileRequest, $id)
    {
        $dataRequest = $authUpdateProfileRequest->validated();
        $returnDataFromService = $this->auth_update_profile_service->methodUpdateProfileInterface($dataRequest, $authUpdateProfileRequest, $id);
        return response()->json([
            "message" => "profile update successfully",
            "data" => $returnDataFromService,
        ], 200);
    }

    public function logout(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    "message" => "you are not logged in"
                ], 401);
            }

            $user = $request->user();
            $user->currentAccessToken()->delete();
            return response()->json([
                "message" => "logged out successfully",
            ], 201);
        } catch (\Exception $error) {
            return response()->json([
                "error_message" => $error->getMessage(),
            ]);
        }
    }
    public function createAdmin(AdminCreateRequest $adminCreateRequest){
        $dataRequest = $adminCreateRequest->validated();
        $returnDataFromService = $this->admin_create_service->methodCreateAdminInterface($dataRequest , $adminCreateRequest);
        return response()->json([
            "message" => "account admin created",
            "data" => $returnDataFromService,
        ] , 201);
    }
}
