<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Stripe\Stripe;
use App\Models\Setting;
use Config;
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
        $smtp = Setting::first();  
        if ($smtp && $smtp->smtp_host) {
            Config::set('mail.mailers.smtp.host', $smtp->smtp_host);
            Config::set('mail.mailers.smtp.port', $smtp->smtp_port);
            Config::set('mail.mailers.smtp.username', $smtp->smtp_username);            
            Config::set('mail.mailers.smtp.password', $smtp->smtp_password);
            Config::set('mail.mailers.smtp.encryption', $smtp->smtp_encryption);            
            Config::set('mail.from.name', Config('app.name'));
            Config::set('mail.from.address', $smtp->smtp_from_address);
        }
    }
}
