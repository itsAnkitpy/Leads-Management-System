<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NotificationTemplate;
use App\Models\Lead;
use App\Events\BulkMessageRequested;
use Illuminate\Support\Facades\Log; // <-- Import Log
use Exception; // <-- Import Exception

class BulkWhatsappController extends Controller
{
    /**
     * Display the bulk WhatsApp sending form.
     */
    public function index()
    {
        $templates = NotificationTemplate::where('type', 'whatsapp')->get();
        $leads = Lead::select('id', 'name', 'contact')->get();
        return view('masters.bulk-whatsapp.index', compact('templates', 'leads'));
    }

    /**
     * Handle the form submission, validate, and dispatch the event.
     */
    public function send(Request $request)
    {
        Log::info('Bulk WhatsApp send request initiated.');
        try {
            $request->validate([
                'template_id' => 'required|exists:client.notification_templates,id',
            ]);

            $leadIds = json_decode($request->input('selected_lead_ids', '[]'), true);
            $additionalNumbers = json_decode($request->input('processed_numbers', '[]'), true);

            if (empty($leadIds) && empty($additionalNumbers)) {
                Log::warning('Bulk WhatsApp request failed validation: No recipients provided.');
                return redirect()->back()->withErrors(['recipients' => 'You must select at least one lead or add a valid phone number.']);
            }
            
            Log::info('Bulk WhatsApp request validated successfully.', [
                'template_id' => $request->input('template_id'),
                'lead_count' => count($leadIds),
                'number_count' => count($additionalNumbers)
            ]);

            event(new BulkMessageRequested(
                $request->input('template_id'),
                $leadIds,
                $additionalNumbers,
                session('client_code')
            ));

            Log::info('BulkMessageRequested event dispatched successfully.');
            return redirect()->route('bulk-whatsapp.index')->with('success', 'Bulk messaging job has been started. Messages will be sent in the background.');

        } catch (Exception $e) {
            Log::error('An error occurred in BulkWhatsappController@send: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->withErrors(['error' => 'An unexpected error occurred. Please try again later.']);
        }
    }
}