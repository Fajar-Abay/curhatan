<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserTyping implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $userId;
    public $userName;
    public $receiverId;

    /**
     * Create a new event instance.
     */
    public function __construct($userId, $userName, $receiverId)
    {
        $this->userId = $userId;
        $this->userName = $userName;
        $this->receiverId = $receiverId;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.'.$this->receiverId),
        ];
    }
    
    public function broadcastAs()
    {
        return 'client-typing';
    }

    public function broadcastWith()
    {
        return [
            'userID' => $this->userId,
            'userName' => $this->userName,
            'selectedUserID' => $this->receiverId
        ];
    }
}
