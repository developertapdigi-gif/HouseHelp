<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{UserController,DashboardController,ProfileController,DistributorController,ClientController,MSegmentController};


Route::get('user/login', [UserController::class, 'login'])->name('login');
Route::post('user/loginpost', [UserController::class, 'loginPost'])->name('user.loginpost');
Route::get('password/reset', [UserController::class, 'showResetForm'])->name('reset.form');
Route::post('password/email', [UserController::class, 'postResetForm'])->name('reset.email');
Route::get('password/reset/{token}', [UserController::class, 'showNewPassForm'])->name('reset.token');
Route::post('password/reset', [UserController::class, 'setNewPass'])->name('reset.setpass');

Route::group(['middleware' => ['auth']], function() {
    Route::get('/', [DashboardController::class, 'index'])->name('user.dashboard');     
    Route::post('logout', [UserController::class, 'logout'])->name('user.logout');  
    // profile    
    Route::get('profile', [UserController::class, 'getProfile'])->name('user.profile');
    Route::put('profile/update', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::post('profile/changepassword', [UserController::class, 'changePassword'])->name('user.changepassword');
    
    Route::group(['middleware' => ['role:admin']], function () { 
       
    });
    Route::group(['middleware' => ['role:admin|comp']], function () { 
       
    });
});

