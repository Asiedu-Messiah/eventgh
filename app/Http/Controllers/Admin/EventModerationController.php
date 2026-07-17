<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Venue;
use Illuminate\Http\Request;

class EventModerationController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::with('organizer', 'category', 'venue')
            ->latest()
            ->paginate(15);

        return view('admin.events', compact('events'));
    }

    public function edit(Event $event)
    {
        $event->load('ticketTypes', 'organizer');
        $categories = EventCategory::all();
        $venues = Venue::all();

        return view('admin.events.edit', compact('event', 'categories', 'venues'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'event_category_id' => ['required', 'exists:event_categories,id'],
            'venue_id' => ['required', 'exists:venues,id'],
            'description' => ['required', 'string'],
            'event_date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['nullable'],
            'status' => ['required', 'in:draft,published,cancelled,completed'],
            'is_featured' => ['nullable', 'boolean'],
            'ticket_types' => ['required', 'array'],
            'ticket_types.*.id' => ['nullable', 'exists:ticket_types,id'],
            'ticket_types.*.name' => ['required', 'string', 'max:255'],
            'ticket_types.*.price' => ['required', 'numeric', 'min:0'],
            'ticket_types.*.quantity_available' => ['required', 'integer', 'min:0'],
        ]);

        $event->update([
            'event_category_id' => $validated['event_category_id'],
            'venue_id' => $validated['venue_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'event_date' => $validated['event_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'] ?? null,
            'status' => $validated['status'],
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $validated['status'] === 'published' && ! $event->published_at ? now() : $event->published_at,
        ]);

        foreach ($validated['ticket_types'] as $row) {
            $ticketType = ! empty($row['id']) ? $event->ticketTypes()->find($row['id']) : null;

            if ($ticketType) {
                $ticketType->update([
                    'name' => $row['name'],
                    'price' => $row['price'],
                    // never let admin set availability below tickets already sold
                    'quantity_available' => max((int) $row['quantity_available'], $ticketType->quantity_sold),
                ]);
            } else {
                $event->ticketTypes()->create([
                    'name' => $row['name'],
                    'price' => $row['price'],
                    'quantity_available' => $row['quantity_available'],
                ]);
            }
        }

        return redirect()->route('admin.events.index')->with('status', "\"{$event->title}\" has been updated.");
    }

    public function toggleFeatured(Event $event)
    {
        $event->update(['is_featured' => ! $event->is_featured]);

        return back()->with('status', 'Event featured status updated.');
    }

    public function cancel(Event $event)
    {
        $event->update(['status' => 'cancelled']);

        return back()->with('status', "\"{$event->title}\" has been cancelled.");
    }
}
