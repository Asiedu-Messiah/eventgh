<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $organizer = $request->user()->organizer;

        if (! $organizer) {
            return redirect()->route('organizer.register');
        }

        $events = $organizer->events()->with('ticketTypes')->get();

        $stats = [
            'upcoming_events' => $events->where('event_date', '>=', now()->toDateString())->count(),
            'tickets_sold' => $events->flatMap->ticketTypes->sum('quantity_sold'),
            'revenue' => $organizer->events()
                ->join('orders', 'orders.event_id', '=', 'events.id')
                ->where('orders.payment_status', 'paid')
                ->whereMonth('orders.purchased_at', now()->month)
                ->sum('orders.total'),
            'checkins_today' => $organizer->events()
                ->join('checkins', 'checkins.event_id', '=', 'events.id')
                ->whereDate('checkins.checked_in_at', now()->toDateString())
                ->count(),
        ];

        return view('organizer.dashboard', compact('organizer', 'events', 'stats'));
    }

    public function register()
    {
        return view('organizer.register');
    }

    public function storeRegistration(Request $request)
    {
        $validated = $request->validate([
            'organization_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'momo_number' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string'],
        ]);

        $request->user()->organizer()->create([
            ...$validated,
            'verified_status' => 'pending',
        ]);

        $request->user()->update(['role' => 'organizer']);

        return redirect()->route('organizer.dashboard')
            ->with('status', 'Application submitted. Your account will be verified by an admin before your events go live.');
    }
}
