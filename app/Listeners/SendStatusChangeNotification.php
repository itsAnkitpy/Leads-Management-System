<?php

namespace App\Listeners;

use App\Events\LeadStatusChanged;
use App\Jobs\SendNotificationJob;
use App\Models\Lead;
use App\Models\NotificationTrigger;
use App\Services\Helper;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendStatusChangeNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\LeadStatusChanged  $event
     * @return void
     */
    public function handle(LeadStatusChanged $event)
    {
        // Set the DB context for this client
        Helper::getNewConnectionOfDatabase($event->clientCode);
        Log::info('SendStatusChangeNotification listener handled for lead: ' . $event->leadId);

        $lead = Lead::find($event->leadId);

        if (!$lead) {
            Log::error('Lead not found with ID: ' . $event->leadId . ' inside SendStatusChangeNotification listener.');
            return;
        }

        // Get ALL active triggers for this event and status
        $triggers = NotificationTrigger::where('event_name', 'lead_status_changed')
            ->where('status_id', $lead->status)
            ->where('is_active', true)
            ->get();

        if ($triggers->isEmpty()) {
            Log::warning('No active notification triggers found for lead: ' . $lead->id . ' with status: ' . $lead->status);
            return;
        }

        // Loop through each trigger and dispatch a separate job
        foreach ($triggers as $trigger) {
            if ($trigger->template) {
                Log::info('Dispatching SendNotificationJob for lead: ' . $lead->id . ' with trigger: ' . $trigger->id . ' and template: ' . $trigger->template->id);
                
                // **THE FIX:** Use the correct argument order for the job's constructor
                // __construct($templateId, $clientCode, $leadId = null, $recipientNumber = null)
                SendNotificationJob::dispatch(
                    $trigger->template->id,
                    $event->clientCode,
                    $lead->id,
                    null // No raw number needed here, it's for a specific lead
                );
            } else {
                Log::error('Notification trigger ' . $trigger->id . ' is missing a valid template. Template ID: ' . $trigger->template_id);
            }
        }
    }
}
