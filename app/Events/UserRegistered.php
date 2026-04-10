<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;


class UserRegistered implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public User $user;

  
    public function __construct(User $user)
    {
        $this->user = $user;
    }


    public function broadcastOn(): array
    {
        return [
            new Channel('users'),

        
        ];
    }

   
    public function broadcastAs(): string
    {
        return 'user.registered';
    }

   
    public function broadcastWith(): array
    {
        return [
            'id'      => $this->user->id,
            'name'    => $this->user->name,
            'email'   => $this->user->email,
            'message' => 'Naya user register hua: ' . $this->user->name,
        ];
    }
}
