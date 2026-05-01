<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use App\Models\NotificationTemplate;
use Illuminate\Http\Request;

class NotificationTemplateController extends Controller
{
    /**
     * A centralized list of available placeholders for notification templates.
     * The key is the value that will be stored (e.g., 'lead_name')
     * The value is the user-friendly text displayed in the dropdown (e.g., 'Lead Name')
     */
    private $placeholders = [
        'lead_name' => 'Lead Name',
        'lead_contact' => 'Lead Contact',
        'lead_email' => 'Lead Email',
        'status_name' => 'Status Name',
        'client_name' => 'Client Name',
        'client_phone' => 'Client Phone',
    ];

    public function index()
    {
        $templates = NotificationTemplate::all();
        return view('masters.notification-templates.index', compact('templates'));
    }

    public function create()
    {
        // Pass the placeholders array to the create view
        return view('masters.notification-templates.create', ['placeholders' => $this->placeholders]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:email,whatsapp',
            'subject' => 'nullable|string|max:255',
            'body' => 'nullable|string',
            'provider_template_id' => 'nullable|string|max:255',
            'placeholder_mapping' => 'nullable|json',
            'fallback_mapping' => 'nullable|json', // <-- Add validation for the new field
        ]);

        $data = $request->except(['placeholder_mapping', 'fallback_mapping']);
        
        // Manually decode both JSON strings from the hidden inputs into PHP arrays.
        $data['placeholder_mapping'] = json_decode($request->input('placeholder_mapping', '{}'), true);
        $data['fallback_mapping'] = json_decode($request->input('fallback_mapping', '{}'), true);

        NotificationTemplate::create($data);

        return redirect()->route('notification-templates.index')->with('success', 'Template created successfully.');
    }

    public function edit($id)
    {
        $notificationTemplate = NotificationTemplate::findOrFail($id);
        // Pass both the template and the placeholders array to the edit view
        return view('masters.notification-templates.edit', [
            'notificationTemplate' => $notificationTemplate,
            'placeholders' => $this->placeholders
        ]);
    }

    public function update(Request $request, $id)
    {
        $notificationTemplate = NotificationTemplate::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:email,whatsapp',
            'subject' => 'nullable|string|max:255',
            'body' => 'nullable|string',
            'provider_template_id' => 'nullable|string|max:255',
            'placeholder_mapping' => 'nullable|json',
            'fallback_mapping' => 'nullable|json', // <-- Add validation for the new field
        ]);

        $data = $request->except(['placeholder_mapping', 'fallback_mapping']);

        // Manually decode both JSON strings from the hidden inputs into PHP arrays.
        $data['placeholder_mapping'] = json_decode($request->input('placeholder_mapping', '{}'), true);
        $data['fallback_mapping'] = json_decode($request->input('fallback_mapping', '{}'), true);

        $notificationTemplate->update($data);

        return redirect()->route('notification-templates.index')->with('success', 'Template updated successfully.');
    }

    public function destroy($id)
    {
        $notificationTemplate = NotificationTemplate::findOrFail($id);
        $notificationTemplate->delete();

        return redirect()->route('notification-templates.index')->with('success', 'Template deleted successfully.');
    }
}