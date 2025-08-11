<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageEvent2 implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    /**
     * Create a new event instance.
     */
    public $chatData;
    public function __construct($chatData)
    {
        $this->chatData = $chatData;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */

    public function broadcastWith()
    {
        return ['chat' => $this->chatData,'test'=>'testing'];
    }

    // broadcastWith function Laravel events ke andar custom data define karne ke liye use hota hai jo broadcast (Pusher, WebSockets) ke zariye client ko bheja jata hai.
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('broadcastMessage'),
        ];
    }

    // event ka name apni mrzi sai define kr sktay ho as a alias
    public function broadcastAs()
    {
        return 'getChatMessage';
    }
}
