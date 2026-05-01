<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
// Import the interface
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// Implement the ShouldQueue interface here
class BulkMessageRequested implements ShouldQueue
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $templateId;
    public $leadIds;
    public $additionalNumbers;
    public $clientCode;

    /**
     * Create a new event instance.
     *
     * @param int $templateId
     * @param array $leadIds
     * @param array $additionalNumbers
     * @param string $clientCode
     * @return void
     */
    public function __construct($templateId, $leadIds, $additionalNumbers, $clientCode)
    {
        $this->templateId = $templateId;
        $this->leadIds = $leadIds;
        $this->additionalNumbers = $additionalNumbers;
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