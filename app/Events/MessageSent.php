<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class MessageSent implements ShouldBroadcastNow

{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        // Broadcast ke kedua user yang terlibat dalam chat
        return [
            new PrivateChannel('chat.'.$this->message->pengirim_id),
            new PrivateChannel('chat.'.$this->message->penerima_id),
        ];
    }

    public function broadcastAs()
    {
        return 'MessageSent';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'pengirim_id' => $this->message->pengirim_id,
            'penerima_id' => $this->message->penerima_id,
            'pesan' => $this->message->pesan,
            'senderName' => $this->message->pengirim->name ?? 'User',
            'message' => [
                'pesan' => $this->message->pesan,
                'status' => $this->message->status,
            ],
            'created_at' => $this->message->created_at->toDateTimeString(),
        ];
    }
}
