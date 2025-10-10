<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use App\Models\Message;

class MessageSent implements ShouldBroadcast
{
    use SerializesModels;

    public $message;

    public function __construct(Message $message)
    {
        $this->message = $message->fresh(); // load latest
    }

    // use private channel per customer so agent clients can subscribe
    public function broadcastOn()
    {
        return new PrivateChannel('customer.' . $this->message->customer_id);
    }

    public function broadcastWith()
    {
        return ['message' => $this->message];
    }
}
