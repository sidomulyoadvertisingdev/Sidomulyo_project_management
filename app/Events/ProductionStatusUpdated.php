<?php

namespace App\Events;

use App\Models\Production;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class ProductionStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $production;

    public function __construct(Production $production)
    {
        $this->production = $production;
    }

    public function broadcastOn()
    {
        return new Channel('productions'); // channel publik
    }

    public function broadcastAs()
    {
        return 'ProductionStatusUpdated';
    }
}
