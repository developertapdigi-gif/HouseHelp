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
        Route::get('distributor/fetch-list', [DistributorController::class, 'fetchData'])->name('fetch.distributors'); 
        Route::resource('distributor',DistributorController::class);        
        Route::get('msegment/list', [MSegmentController::class, 'fetchData'])->name('fetch.msegment');
        Route::resource('msegment',MSegmentController::class);
    });
    Route::group(['middleware' => ['role:admin|distributor']], function () { 
        Route::get('client/fetch-list', [ClientController::class, 'fetchData'])->name('fetch.clients'); 
        Route::resource('client',ClientController::class);
    });
});

