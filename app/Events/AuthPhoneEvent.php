<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AuthPhoneEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $otp;
    public $returnDataRepository;
    /**
     * Create a new event instance.
     */
    public function __construct($returnDataRepository , $otp)
    {
        $this->otp = $otp;
        $this->returnDataRepository = $returnDataRepository;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
