<?php

namespace App\Providers;

use App\Events\UserRegistered;
use App\Listeners\SendWelcomeNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
   
    protected $listen = [
        UserRegistered::class => [
            SendWelcomeNotification::class,
            
        ],
    ];

    public function boot(): void
    {
        //
    }
}
