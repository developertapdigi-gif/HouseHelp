<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{AuthController,JobController};

Route::group(['prefix' => 'v1'], function () {
    Route::post('user/register', [AuthController::class, 'register']);    
    Route::post('user/login', [AuthController::class, 'login']);   
    Route::post('password/forgot', [AuthController::class, 'forgotPass']);   
    
    Route::get('settings', [AuthController::class, 'fetchSettings']);

    Route::group(['middleware' => 'auth:api'], function () { 
        Route::get('user/logout', [AuthController::class, 'logout']);    
        Route::get('user/profile', [AuthController::class, 'getProfile']);
        Route::post('profile/update', [AuthController::class, 'profileUpdate']);
        Route::post('password/update', [AuthController::class, 'passwordUpdate']);
        Route::post('user/profile-image', [AuthController::class, 'updateProfileImage']);
        Route::post('email/otp-verify', [AuthController::class, 'verifyOtpVerification']); 
        # Job APIS
        Route::get('trader/jobs', [JobController::class, 'homeListing']);
    });
});