<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use App\Models\NotificationTemplate;
use App\Models\NotificationTrigger;
use App\Models\Status;
use Illuminate\Http\Request;

class NotificationTriggerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $triggers = NotificationTrigger::with('template', 'status')->get();
        return view('masters.notification-triggers.index', compact('triggers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $templates = NotificationTemplate::all();
        $statuses = Status::all();
        return view('masters.notification-triggers.create', compact('templates', 'statuses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $request->validate([
            'status_id' => 'required|exists:client.statuses,id',
            'template_id' => 'required|exists:client.notification_templates,id',
        ]);

        $data = $request->all();
        $data['event_name'] = 'lead_status_changed';

        NotificationTrigger::create($data);

        return redirect()->route('notification-triggers.index')->with('success', 'Notification trigger created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $notificationTrigger = NotificationTrigger::findOrFail($id);
        return view('masters.notification-triggers.show', compact('notificationTrigger'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $notificationTrigger = NotificationTrigger::findOrFail($id);
        $templates = NotificationTemplate::all();
        $statuses = Status::all();
        return view('masters.notification-triggers.edit', compact('notificationTrigger', 'templates', 'statuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $notificationTrigger = NotificationTrigger::findOrFail($id);
        $request->validate([
            'status_id' => 'required|exists:client.statuses,id',
            'template_id' => 'required|exists:client.notification_templates,id',
        ]);

        $data = $request->all();
        $data['event_name'] = 'lead_status_changed';

        $notificationTrigger->update($data);

        return redirect()->route('notification-triggers.index')->with('success', 'Notification trigger updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $notificationTrigger = NotificationTrigger::findOrFail($id);
        $notificationTrigger->delete();
        return redirect()->route('notification-triggers.index')->with('success', 'Notification trigger deleted successfully.');
    }
}