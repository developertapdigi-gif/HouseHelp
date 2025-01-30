<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Stripe\Stripe;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Stripe::setApiKey('sk_test_51G3iTFHSfMJ3kIX56aSMJ3Zs4jqlohbEltE8PXBAxpvbKd9mCVITbCpcrQoBxQ5kasP9eJ5DSJEQFd60Yfr24uow00mHGWB1Sw');
    }
}
