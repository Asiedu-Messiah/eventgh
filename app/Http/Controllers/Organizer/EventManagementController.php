<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventManagementController extends Controller
{
    public function index(Request $request)
    {
        $events = $request->user()->organizer->events()
            ->with(['category', 'venue', 'ticketTypes'])
            ->latest('event_date')
            ->paginate(10);

        return view('organizer.events.index', compact('events'));
    }

    public function create()
    {
        $categories = EventCategory::all();
        $venues = Venue::all();

        return view('organizer.events.create', compact('categories', 'venues'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'event_category_id' => ['required', 'exists:event_categories,id'],
            'venue_id' => ['required', 'exists:venues,id'],
            'description' => ['required', 'string'],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required'],
            'end_time' => ['nullable'],
            'ticket_names' => ['required', 'array'],
            'ticket_names.*' => ['required', 'string', 'max:255'],
            'ticket_prices' => ['required', 'array'],
            'ticket_prices.*' => ['required', 'numeric', 'min:0'],
            'ticket_quantities' => ['required', 'array'],
            'ticket_quantities.*' => ['required', 'integer', 'min:1'],
        ]);

        $event = $request->user()->organizer->events()->create([
            'event_category_id' => $validated['event_category_id'],
            'venue_id' => $validated['venue_id'],
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::random(6),
            'description' => $validated['description'],
            'event_date' => $validated['event_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'] ?? null,
            'status' => 'draft',
        ]);

        foreach ($validated['ticket_names'] as $i => $name) {
            $event->ticketTypes()->create([
                'name' => $name,
                'price' => $validated['ticket_prices'][$i],
                'quantity_available' => $validated['ticket_quantities'][$i],
            ]);
        }

        return redirect()->route('organizer.events.index')
            ->with('status', 'Event created as a draft. Publish it when you\'re ready to sell tickets.');
    }

    public function publish(Request $request, Event $event)
    {
        $this->authorizeOwnership($request, $event);

        $event->update(['status' => 'published', 'published_at' => now()]);

        return back()->with('status', 'Event published and now visible to the public.');
    }

    public function attendees(Request $request, Event $event)
    {
        $this->authorizeOwnership($request, $event);

        $tickets = \App\Models\Ticket::whereHas('orderItem.ticketType', fn ($q) => $q->where('event_id', $event->id))
            ->with('orderItem.ticketType')
            ->get();

        return view('organizer.events.attendees', compact('event', 'tickets'));
    }

    protected function authorizeOwnership(Request $request, Event $event): void
    {
        abort_unless($event->organizer_id === $request->user()->organizer?->id, 403);
    }
}
