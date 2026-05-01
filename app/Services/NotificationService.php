<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\Client;
use App\Models\NotificationTemplate;
use App\Models\NotificationLog; // <-- Import the NotificationLog model
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Mail\GenericNotificationEmail;
use Illuminate\Support\Facades\Log;
use Exception; // <-- Import Exception

class NotificationService
{
    public function sendEmail($recipientEmail, $subject, $body, Client $client, NotificationTemplate $template)
    {
        Log::info('sendEmail method called for recipient: ' . $recipientEmail);
        
        $log = NotificationLog::create([
            'recipient' => $recipientEmail,
            'type' => 'email',
            'template_id' => $template->id,
            'content' => $body,
            'status' => 'pending',
        ]);

        try {
            Mail::to($recipientEmail)->send(new GenericNotificationEmail($subject, $body, $client));
            
            $log->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);
            Log::info('Email sent successfully and logged for recipient: ' . $recipientEmail);

        } catch (Exception $e) {
            $log->update(['status' => 'failed']);
            Log::error('Failed to send email for recipient: ' . $recipientEmail, ['error' => $e->getMessage()]);
        }
    }

    public function sendWhatsApp($recipientNumber, NotificationTemplate $template, $params)
    {
        $log = NotificationLog::create([
            'recipient' => $recipientNumber,
            'type' => 'whatsapp',
            'template_id' => $template->id,
            'content' => json_encode(['template_id' => $template->provider_template_id, 'params' => $params]),
            'status' => 'pending',
        ]);

        try {
            $apiKey = config('services.gupshup.api_key');
            $srcName = config('services.gupshup.src_name');
            $srcNumber = config('services.gupshup.src_number');

            if (!$apiKey || !$srcName || !$srcNumber) {
                Log::error('Gupshup credentials not fully configured.');
                $log->update(['status' => 'failed']);
                return;
            }

            $url = 'https://api.gupshup.io/sm/api/v1/template/msg';

            $response = Http::withHeaders([
                'Content-Type' => 'application/x-www-form-urlencoded',
                'apikey' => $apiKey,
            ])->asForm()->post($url, [
                'channel' => 'whatsapp',
                'source' => $srcNumber,
                'destination' => $recipientNumber,
                'template' => json_encode([
                    'id' => $template->provider_template_id,
                    'params' => $params,
                ]),
                'src.name' => $srcName
            ]);

            if ($response->successful()) {
                $log->update(['status' => 'sent', 'sent_at' => now()]);
                Log::info('WhatsApp message sent successfully to: ' . $recipientNumber, ['response' => $response->json()]);
            } else {
                $log->update(['status' => 'failed']);
                Log::error('Failed to send WhatsApp message to: ' . $recipientNumber, ['response' => $response->body()]);
            }

        } catch (Exception $e) {
            $log->update(['status' => 'failed']);
            Log::error('Exception while sending WhatsApp message: ' . $e->getMessage());
        }
    }
}