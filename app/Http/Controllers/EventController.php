<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Venue;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::query()
            ->published()
            ->with(['category', 'venue', 'ticketTypes'])
            ->upcoming();

        if ($request->filled('category')) {
            $query->where('event_category_id', $request->category);
        }

        if ($request->filled('region')) {
            $query->whereHas('venue', fn ($q) => $q->where('region', $request->region));
        }

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('date_from')) {
            $query->where('event_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('event_date', '<=', $request->date_to);
        }

        $sort = $request->get('sort', 'date');
        if ($sort === 'featured') {
            $query->orderByDesc('is_featured')->orderBy('event_date');
        } elseif ($sort === 'price') {
            $query->orderBy('event_date'); // price sort handled client-side/via ticket types join if needed
        }

        $events = $query->paginate(12)->withQueryString();

        $categories = EventCategory::all();
        $regions = Venue::select('region')->distinct()->pluck('region');

        return view('events.index', compact('events', 'categories', 'regions'));
    }

    public function show(string $slug)
    {
        $event = Event::where('slug', $slug)
            ->published()
            ->with(['category', 'venue', 'organizer', 'ticketTypes'])
            ->firstOrFail();

        $similarEvents = Event::published()
            ->where('event_category_id', $event->event_category_id)
            ->where('id', '!=', $event->id)
            ->upcoming()
            ->limit(3)
            ->get();

        return view('events.show', compact('event', 'similarEvents'));
    }
}
