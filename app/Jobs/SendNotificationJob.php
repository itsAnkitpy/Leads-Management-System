<?php

namespace App\Jobs;

use App\Models\Lead;
use App\Models\Client;
use App\Models\NotificationTemplate;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Services\Helper;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $templateId;
    public $clientCode;
    public $leadId;
    public $recipientNumber;

    /**
     * Create a new job instance.
     *
     * @param int $templateId
     * @param string $clientCode
     * @param int|null $leadId
     * @param string|null $recipientNumber
     */
    public function __construct($templateId, $clientCode, $leadId = null, $recipientNumber = null)
    {
        $this->templateId = $templateId;
        $this->clientCode = $clientCode;
        $this->leadId = $leadId;
        $this->recipientNumber = $recipientNumber;
    }

    /**
     * Execute the job.
     *
     * @param NotificationService $notificationService
     * @return void
     */
    public function handle(NotificationService $notificationService)
    {
        Helper::getNewConnectionOfDatabase($this->clientCode);

        $template = NotificationTemplate::find($this->templateId);
        $client = Client::where('code', $this->clientCode)->first();

        if (!$template || !$client) {
            Log::error('SendNotificationJob failed: Template or Client not found.', [
                'template_id' => $this->templateId, 'client_code' => $this->clientCode
            ]);
            return;
        }

        $lead = null;
        $recipientEmail = null;
        $recipientContact = null;

        // --- Determine Recipient and Find Lead ---
        if ($this->leadId) {
            $lead = Lead::with('status')->find($this->leadId);
            if ($lead) {
                $recipientEmail = $lead->email;
                $recipientContact = $lead->contact;
            }
        } elseif ($this->recipientNumber) {
            $recipientContact = $this->recipientNumber;
        }

        if (empty($recipientEmail) && empty($recipientContact)) {
            Log::warning('SendNotificationJob failed: No valid recipient could be determined.', ['job_data' => $this->getData()]);
            return;
        }

        // --- Build Consolidated DataMap with Fallbacks ---
        // 1. Start with universal data and the template's defaults.
        $dataMap = array_merge(
            [
                'client_name' => $client->name,
                'client_phone' => $client->phone,
            ],
            $template->fallback_mapping ?? []
        );

        // 2. If a lead exists, layer its data on top, but only if the data is not empty.
        if ($lead) {
            $leadData = [
                'lead_name'    => $lead->name,
                'lead_contact' => $lead->contact,
                'lead_email'   => $lead->email,
                'status_name'  => optional($lead->status)->name,
            ];

            foreach ($leadData as $key => $value) {
                if (!empty($value)) {
                    $dataMap[$key] = $value;
                }
            }
        }
        
        // 3. Ensure the primary contact details are in the map.
        $dataMap['lead_contact'] = $recipientContact ?? $dataMap['lead_contact'] ?? '';
        $dataMap['lead_email'] = $recipientEmail ?? $dataMap['lead_email'] ?? '';


        // --- Send notification based on type ---
        if ($template->type === 'email' && $recipientEmail) {
            $subject = $this->replacePlaceholders($template->subject, $dataMap);
            $body = $this->replacePlaceholders($template->body, $dataMap);

            Log::info('Calling sendEmail.', ['recipient' => $recipientEmail]);
            $notificationService->sendEmail($recipientEmail, $subject, $body, $client, $template);
        } elseif ($template->type === 'whatsapp' && $recipientContact) {
            $params = [];
            if (!empty($template->placeholder_mapping)) {
                foreach ($template->placeholder_mapping as $key => $value) {
                    // Use the value from our dynamically built dataMap
                    $params[] = $dataMap[$value] ?? '';
                }
            }

            Log::info('Calling sendWhatsApp.', ['recipient' => $recipientContact, 'params' => $params]);
            $notificationService->sendWhatsApp($recipientContact, $template, $params);
        }
    }

    /**
     * Replace placeholders in a string with values from a data map.
     *
     * @param string|null $content
     * @param array $dataMap
     * @return string
     */
    private function replacePlaceholders($content, $dataMap)
    {
        if (empty($content)) {
            return '';
        }
        foreach ($dataMap as $key => $value) {
            $content = str_replace('{{' . $key . '}}', $value, $content);
        }
        return $content;
    }

    /**
     * Get the job's data for logging.
     *
     * @return array
     */
    private function getData()
    {
        return [
            'template_id' => $this->templateId,
            'client_code' => $this->clientCode,
            'lead_id' => $this->leadId,
            'recipient_number' => $this->recipientNumber,
        ];
    }
}

