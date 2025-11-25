<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

    Route::middleware('api')->prefix('auth')->group(function(){
        Route::post('login' , [AuthController::class , 'login'])->middleware('throttle:2,1');
        Route::post('verify-otp' , [AuthController::class , 'verify_otp'])->middleware('throttle:2,15');
        Route::get('profile' , [AuthController::class , 'profile'])->middleware('auth:sanctum');
        Route::get('edit-profile/{id}' , [AuthController::class , 'editProfile'])->middleware('auth:sanctum');
        Route::post('update-profile/{id}' , [AuthController::class , 'updateProfile'])->middleware('auth:sanctum');
        Route::post('logout' , [AuthController::class , 'logout'])->middleware('auth:sanctum');
        Route::post('create-admin' , [AuthController::class , 'createAdmin'])->middleware('auth:sanctum' , 'role:superAdmin');
    });

?>