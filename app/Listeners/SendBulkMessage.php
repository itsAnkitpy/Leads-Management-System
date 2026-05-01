<?php

namespace App\Listeners;

use App\Events\BulkMessageRequested;
use Illuminate\Queue\InteractsWithQueue;
use App\Services\Helper;
use App\Models\Lead;
use App\Jobs\SendNotificationJob;
use Illuminate\Support\Facades\Log;
use Exception;

class SendBulkMessage
{
    use InteractsWithQueue;

    public function __construct()
    {
        //
    }

    public function handle(BulkMessageRequested $event): void
    {
        try {
            // Add a unique, versioned log message right at the start.
            Log::info('SendBulkMessage Listener Execution: V4-Final-Debug-Attempt');

            Helper::getNewConnectionOfDatabase($event->clientCode);
            Log::info('SendBulkMessage listener handling started.', [
                'client_code' => $event->clientCode,
                'template_id' => $event->templateId,
                'initial_lead_ids' => count($event->leadIds),
                'initial_numbers' => count($event->additionalNumbers)
            ]);

            $templateId = $event->templateId;
            $clientCode = $event->clientCode;
            $uniqueLeadIds = [];
            $dispatchedLeadJobs = 0;
            $dispatchedRawNumberJobs = 0;

            // 1. Process leads selected by their ID
            if (!empty($event->leadIds)) {
                foreach ($event->leadIds as $id) {
                    $uniqueLeadIds[$id] = true;
                }
                Log::info('Processed lead IDs.', ['count' => count($event->leadIds)]);
            }

            // 2. Process the list of additional numbers
            if (!empty($event->additionalNumbers)) {
                $numbersToFind = $event->additionalNumbers;
                
                // Find all existing leads that match the pasted numbers
                $leadsFromNumbers = Lead::whereIn('contact', $numbersToFind)->get();
                
                // Get a list of contact numbers that were found in the database
                $foundContacts = $leadsFromNumbers->pluck('contact')->toArray();

                // Add the leads found to our unique recipient list
                foreach ($leadsFromNumbers as $lead) {
                    if (!isset($uniqueLeadIds[$lead->id])) {
                        $uniqueLeadIds[$lead->id] = true;
                    }
                }

                // **THE FIX:** Identify numbers that did NOT match any lead
                $rawNumbersToSend = array_diff($numbersToFind, $foundContacts);
                
                Log::info('Processed additional numbers.', [
                    'provided_count' => count($numbersToFind),
                    'found_leads_count' => $leadsFromNumbers->count(),
                    'raw_numbers_to_send' => count($rawNumbersToSend)
                ]);

                // Dispatch a SendNotificationJob for each raw number
                foreach ($rawNumbersToSend as $number) {
                    // **THE FIX:** Use the correct job with the right parameters
                    // dispatch(templateId, clientCode, leadId, recipientNumber)
                    SendNotificationJob::dispatch($templateId, $clientCode, null, $number);
                    $dispatchedRawNumberJobs++;
                }
            }

            // 3. Dispatch a SendNotificationJob for each unique lead
            if (!empty($uniqueLeadIds)) {
                Log::info("Preparing to dispatch SendNotificationJob for " . count($uniqueLeadIds) . " unique leads.");
                foreach (array_keys($uniqueLeadIds) as $leadId) {
                    // **THE FIX:** Use the correct argument order
                    // dispatch(templateId, clientCode, leadId, recipientNumber)
                    SendNotificationJob::dispatch($templateId, $clientCode, $leadId, null);
                    $dispatchedLeadJobs++;
                }
            }

            Log::info("Bulk dispatch complete.", [
                'dispatched_lead_jobs' => $dispatchedLeadJobs,
                'dispatched_raw_number_jobs' => $dispatchedRawNumberJobs,
                'client_code' => $clientCode
            ]);

        } catch (Exception $e) {
            Log::error('An error occurred in SendBulkMessage listener: ' . $e->getMessage(), [
                'client_code' => $event->clientCode ?? 'unknown',
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
