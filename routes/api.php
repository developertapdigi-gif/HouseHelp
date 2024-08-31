<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{AuthController};
/*
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
*/


Route::group(['prefix' => 'v1'], function () {
    Route::post('user/register', [AuthController::class, 'register']);    
    Route::post('user/login', [AuthController::class, 'login']);   
    Route::post('password/forgot', [AuthController::class, 'forgotPass']);   
    
    Route::group(['middleware' => 'auth:api'], function () { 
        Route::get('user/logout', [AuthController::class, 'logout']);    
        Route::get('user/profile', [AuthController::class, 'getProfile']);
        Route::post('password/update', [AuthController::class, 'passwordUpdate']);
    });
});