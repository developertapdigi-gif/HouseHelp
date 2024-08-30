<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AgencyStatus;
use App\Http\Controllers\Admin\{UserController,DashboardController,ProfileController,AgencyController,TraderController,SkillCategoriesController,JobController,RoleController,SettingController};
use App\Http\Controllers\Frontend\{AgencyController as Agency,HomeController,AgentController,JobController as Jobs};

Route::get('/', [HomeController::class, 'index']);

/** Admin Routes */
Route::name('supanel.')
    ->prefix('supanel')
    ->group(function () {
   
    
    

    Route::group(['middleware' => ['auth']], function() {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        //Route::post('logout', [UserController::class, 'logout'])->name('logout');
        
        Route::get('agency/fetch-agency', [AgencyController::class, 'fetchData'])->name('fetch.agencies');
        Route::get('agency/changestatus/{id}',[AgencyController::class, 'changeStatus'])->name('agency.changestatus');
        Route::resource('agency',AgencyController::class);
        Route::get('trader/fetch-traders', [TraderController::class, 'fetchData'])->name('fetch.traders');
        Route::resource('trader',TraderController::class);
        
        
        Route::get('setting/fetch-settings', [SettingController::class, 'fetchData'])->name('fetch.settings');
        Route::resource('setting',SettingController::class);
        Route::group(['middleware' => ['role:admin']], function () {
            Route::get('role/fetch-list', [RoleController::class, 'fetchData'])->name('fetch-role');
            Route::resource('role',RoleController::class);
            Route::get('skill-categories/fetch-categories', [SkillCategoriesController::class, 'fetchData'])->name('fetch.skill-categories');
            Route::resource('skill-categories',SkillCategoriesController::class);
        });
    });
});

Route::group(['middleware' => ['guest']], function() {    
   
    //Route::get('password/forgot', [Agency::class, 'showForgotForm'])->name('forgot');
    //Route::post('password/email', [Agency::class, 'postResetForm'])->name('reset.email');
    //Route::get('confirm/{token}', [Agency::class, 'ConfirmPasswordForm'])->name('confirm.token');
    //Route::post('confirm', [Agency::class, 'createNewPass'])->name('createNewPass');
    
    Route::name('user.')
    ->prefix('user')
    ->group(function () {
        Route::get('login', [UserController::class, 'login'])->name('login');
        Route::post('loginpost', [UserController::class, 'loginPost'])->name('loginpost');
        Route::get('password/reset', [UserController::class, 'showResetForm'])->name('reset.form');
        Route::post('password/email', [UserController::class, 'postResetForm'])->name('reset.email');
        Route::get('password/reset/{token}', [UserController::class, 'showNewPassForm'])->name('reset.token');
        Route::post('password/reset', [UserController::class, 'setNewPass'])->name('reset.setpass');
        Route::get('register',[UserController::class,'register'])->name('register');
        Route::post('registerpost',[UserController::class,'registerpost'])->name('registerpost');
        //Route::get('confirm/{token}', [UserController::class, 'ConfirmPasswordForm'])->name('confirm.token');
        //Route::post('confirm', [UserController::class, 'createNewPass'])->name('createNewPass');
    });
    //Route::get('login',[Agency::class,'login'])->name('login');
    //Route::post('user/loginpost', [Agency::class, 'loginPost'])->name('loginpost');
});
/* Frontend Routes */
Route::group(['middleware' => ['auth']], function() {
    Route::post('logout', [UserController::class, 'logout'])->name('logout');
    //Route::get('profile', [Agency::class, 'getProfile'])->name('profile');
    //Route::put('profile/update', [Agency::class, 'updateProfile'])->name('profile.update');
    //Route::post('profile/updateagency', [Agency::class, 'updateAgency'])->name('updateagency');
    //Route::post('profile/changepassword', [Agency::class, 'changePassword'])->name('changepassword');

    // profile
    Route::get('profile', [UserController::class, 'getProfile'])->name('profile');
    Route::put('profile/update', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::post('profile/changepassword', [UserController::class, 'changePassword'])->name('changepassword');
    Route::post('profile/updateagency', [UserController::class, 'updateAgency'])->name('updateagency');

        Route::get('job/fetch-jobs', [JobController::class, 'fetchData'])->name('fetch.jobs');
        Route::post('job/approve', [JobController::class, 'approveJob'])->name('job.approve');
        Route::get('job/upcoming',[JobController::class,'upcoming'])->name('job.upcoming');
        Route::get('job/fetch-upcoming-jobs', [JobController::class, 'fetchUpcomingData'])->name('fetch.upcomingjobs');
        Route::get('job/ongoing',[JobController::class,'ongoing'])->name('job.ongoing');
        Route::get('job/fetch-ongoing-jobs', [JobController::class, 'fetchOngoingData'])->name('fetch.ongoingjobs');
        Route::get('job/completed',[JobController::class,'completed'])->name('job.completed');
        Route::get('job/fetch-completed-jobs', [JobController::class, 'fetchCompletedData'])->name('fetch.completedjobs');
        Route::resource('job',JobController::class);
    
    Route::middleware([AgencyStatus::class])->group(function () {
        Route::get('dashboard', [Agency::class, 'dashboard'])->name('dashboard');
        Route::get('agent/fetch-agents', [AgentController::class, 'fetchData'])->name('fetch.agents');
        Route::resource('agent',AgentController::class);
        //Route::get('job/fetch-jobs', [Jobs::class, 'fetchData'])->name('fetch.jobs');
       // Route::resource('job',Jobs::class);
    });
});

