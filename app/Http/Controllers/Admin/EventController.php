<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    // Show admin dashboard with events
    public function index()
    {
        $events = Event::latest()->get();
        return view('admin.dashboard', compact('events'));
    }

    // Show create event form
    public function create()
    {
        return view('admin.create-event');
    }

    // Store new event
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'event_date' => 'required|date',
            'tickets_available' => 'required|integer|min:1',
        ]);

        Event::create($request->all());

        return redirect()->route('admin.dashboard')
            ->with('success', 'Event created successfully');
    }

    // Show edit form
    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('admin.edit-event', compact('event'));
    }

    // Update event
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'event_date' => 'required|date',
            'tickets_available' => 'required|integer|min:1',
        ]);

        $event = Event::findOrFail($id);
        $event->update($request->all());

        return redirect()->route('admin.dashboard')
            ->with('success', 'Event updated successfully');
    }

    // Delete event
    public function delete($id)
    {
        Event::findOrFail($id)->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Event deleted successfully');
    }
}
