<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{UserController,DashboardController,ProfileController};
use App\Http\Controllers\Frontend\UserController as FrontendUserController;
use Illuminate\Support\Facades\Auth;
/* Common Routes*/

/** Admin Routes */
Route::name('supanel.')
    ->prefix('supanel')
    ->group(function () {

    Route::get('login', [UserController::class, 'login'])->name('login');
    Route::post('user/loginpost', [UserController::class, 'loginPost'])->name('loginpost');
    Route::get('password/reset', [UserController::class, 'showResetForm'])->name('reset.form');
    Route::post('password/email', [UserController::class, 'postResetForm'])->name('reset.email');
    Route::get('password/reset/{token}', [UserController::class, 'showNewPassForm'])->name('reset.token');
    Route::post('password/reset', [UserController::class, 'setNewPass'])->name('reset.setpass');

    Route::group(['middleware' => ['auth']], function() {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('logout', [UserController::class, 'logout'])->name('logout');
        // profile
        Route::get('profile', [UserController::class, 'getProfile'])->name('profile');
        Route::put('profile/update', [UserController::class, 'updateProfile'])->name('profile.update');
        Route::post('profile/changepassword', [UserController::class, 'changePassword'])->name('changepassword');

        Route::group(['middleware' => ['role:admin']], function () {

        });
    });
});

/* Frontend Routes */
    Route::get('/',function(){
        if(Auth::user()){
        return view('welcome');
        }else{
            return redirect('register');
        }
    });
    Route::get('register',[FrontendUserController::class,'register']);
    Route::post('registerpost',[FrontendUserController::class,'registerpost'])->name('registerpost');
    Route::get('password/forgot', [FrontendUserController::class, 'showForgotForm'])->name('forgot');
    Route::post('password/email', [FrontendUserController::class, 'postResetForm'])->name('reset.email');
    Route::get('confirm/{token}', [FrontendUserController::class, 'ConfirmPasswordForm'])->name('confirm.token');
    Route::post('confirm', [FrontendUserController::class, 'createNewPass'])->name('createNewPass');
    Route::get('login',[FrontendUserController::class,'login'])->name('login');
    Route::post('user/loginpost', [FrontendUserController::class, 'loginPost'])->name('loginpost');

    Route::group(['middleware' => ['auth']], function() {
        Route::post('logout', [FrontendUserController::class, 'logout'])->name('logout');
        // profile
        Route::get('profile', [FrontendUserController::class, 'getProfile'])->name('profile');
        Route::put('profile/update', [FrontendUserController::class, 'updateProfile'])->name('profile.update');
        Route::post('profile/changepassword', [UserController::class, 'changePassword'])->name('changepassword');

        Route::group(['middleware' => ['role:admin']], function () {

        });
    });

