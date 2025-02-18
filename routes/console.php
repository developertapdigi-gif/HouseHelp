<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Schedule::command('app:job-in-progress')->daily()->runInBackground()->withoutOverlapping();
Schedule::command('app:job-completed')->daily()->runInBackground()->withoutOverlapping();
Schedule::command('app:subscription-reminder')->daily()->runInBackground()->withoutOverlapping();