<?php

namespace App\Events;

use App\Models\Lead;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class LeadStatusChanged
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * The lead instance.
     *
     * @var \App\Models\Lead
     */
    public $leadId;

    /**
     * The client code for DB context.
     *
     * @var string
     */
    public $clientCode;

    /**
     * Create a new event instance.
     *
     * @param \App\Models\Lead $lead
     * @param string $clientCode
     * @return void
     */
    public function __construct($leadId, $clientCode)
    {
        $this->leadId = $leadId;
        $this->clientCode = $clientCode;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
