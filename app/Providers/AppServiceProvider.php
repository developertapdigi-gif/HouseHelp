<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Config;
use Stripe\Stripe;
use App\Models\Setting;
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
        $smtpSettings = Setting::first(); 
        if ($smtpSettings && $smtpSettings->smtp_host) {               
            Config::set('mail.mailers.smtp.host', $smtpSettings->smtp_host);
            Config::set('mail.mailers.smtp.port', $smtpSettings->smtp_port);
            Config::set('mail.mailers.smtp.username', $smtpSettings->smtp_username);
            Config::set('mail.mailers.smtp.password', $smtpSettings->smtp_encryption);
            Config::set('mail.mailers.smtp.encryption',$smtpSettings->smtp_password);
            Config::set('mail.from.address',$smtpSettings->smtp_from_address);
            Config::set('mail.from.name',Config('app.name'));
        }
    }
}
