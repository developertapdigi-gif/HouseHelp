<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AgencyStatus;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\{UserController,DashboardController,ProfileController,AgencyController,TraderController,SkillCategoriesController,JobController,RoleController,SettingController,AgentController,NotificationController,SubscriptionPlanController};

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('login', function() {
    return redirect(route('user.login'));
})->name('login');

Route::name('user.')->prefix('user')->middleware(['guest'])->group(function() {  
        Route::get('login', [UserController::class, 'login'])->name('login');
        Route::post('loginpost', [UserController::class, 'loginPost'])->name('loginpost');
        Route::get('password/reset', [UserController::class, 'showResetForm'])->name('reset.form');
        Route::post('password/email', [UserController::class, 'postResetForm'])->name('reset.email');
        Route::get('password/reset/{token}', [UserController::class, 'showNewPassForm'])->name('reset.token');
        Route::post('password/reset', [UserController::class, 'setNewPass'])->name('reset.setpass');
        Route::get('register',[UserController::class,'register'])->name('register');
        Route::post('registerpost',[UserController::class,'registerpost'])->name('registerpost');
});   

Route::group(['middleware' => ['auth']], function() {
    Route::post('logout', [UserController::class, 'logout'])->name('logout');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // profile
    Route::get('profile', [UserController::class, 'getProfile'])->name('profile');
    Route::put('profile/update', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::post('profile/changepassword', [UserController::class, 'changePassword'])->name('changepassword');
    Route::post('profile/updateagency', [UserController::class, 'updateAgency'])->name('updateagency');

    Route::middleware([AgencyStatus::class])->group(function () {
        Route::get('job/fetch-jobs', [JobController::class, 'fetchData'])->name('fetch.jobs');
        Route::post('job/approve', [JobController::class, 'approveJob'])->name('job.approve');
        Route::get('job/upcoming',[JobController::class,'upcoming'])->name('job.upcoming');
        Route::get('job/fetch-upcoming-jobs', [JobController::class, 'fetchUpcomingData'])->name('fetch.upcomingjobs');
        Route::get('job/ongoing',[JobController::class,'ongoing'])->name('job.ongoing');
        Route::get('job/fetch-ongoing-jobs', [JobController::class, 'fetchOngoingData'])->name('fetch.ongoingjobs');
        Route::get('job/completed',[JobController::class,'completed'])->name('job.completed');
        Route::get('job/fetch-completed-jobs', [JobController::class, 'fetchCompletedData'])->name('fetch.completedjobs');
        Route::get('job/hired-employees', [JobController::class, 'hiredEmployee'])->name('fetch.hiredemployees');
        Route::post('job/approveemployee', [JobController::class, 'approveEmployee'])->name('job.approveemployee');
        Route::get('job/grid-index',[JobController::class, 'gridIndex']);
        Route::resource('job',JobController::class);   
        Route::get('agent/fetch-agents', [AgentController::class, 'fetchData'])->name('fetch.agents');
        Route::get('agent/changestatus/{id}',[AgentController::class, 'changeStatus'])->name('agent.changestatus');
        Route::resource('agent',AgentController::class);
        Route::resource('notifications',NotificationController::class);      
     
    });
    Route::group(['middleware' => ['role:admin']], function () {
        Route::get('skill-categories/fetch-categories', [SkillCategoriesController::class, 'fetchData'])->name('fetch.skill-categories');
        Route::get('skill-categories/changestatus/{id}',[SkillCategoriesController::class, 'changeStatus'])->name('skill-categories.changestatus');
        Route::resource('skill-categories',SkillCategoriesController::class);
        Route::get('trader/fetch-traders', [TraderController::class, 'fetchData'])->name('fetch.traders');
        Route::get('trader/changestatus/{id}',[TraderController::class, 'changeStatus'])->name('trader.changestatus');
        Route::resource('trader',TraderController::class);
        Route::get('agency/fetch-agency', [AgencyController::class, 'fetchData'])->name('fetch.agencies');
        Route::get('agency/changestatus/{id}',[AgencyController::class, 'changeStatus'])->name('agency.changestatus');
        Route::resource('agency',AgencyController::class);
        Route::get('role/fetch-list', [RoleController::class, 'fetchData'])->name('fetch-role');
        Route::resource('role',RoleController::class);
        Route::get('setting/fetch-settings', [SettingController::class, 'fetchData'])->name('fetch.settings');
        Route::resource('setting',SettingController::class);
        Route::get('plans/list', [SubscriptionPlanController::class, 'fetchData'])->name('fetch.plans');
        Route::resource('plans',SubscriptionPlanController::class);
    });
});

