<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendWelcomeNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(UserRegistered $event): void
    {
        $user = $event->user;

    
        Log::info('Naya user register hua!', [
            'user_id' => $user->id,
            'name'    => $user->name,
            'email'   => $user->email,
            'time'    => now()->toDateTimeString(),
        ]);

    }
}
