<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\CheckinService;
use Illuminate\Http\Request;

class CheckinController extends Controller
{
    public function show(Request $request, Event $event)
    {
        abort_unless($event->organizer_id === $request->user()->organizer?->id, 403);

        $checkedInCount = $event->checkins()->count();
        $totalTickets = $event->ticketTypes()->sum('quantity_sold');

        return view('organizer.checkin', compact('event', 'checkedInCount', 'totalTickets'));
    }

    public function scan(Request $request, Event $event, CheckinService $service)
    {
        abort_unless($event->organizer_id === $request->user()->organizer?->id, 403);

        $validated = $request->validate([
            'ticket_code' => ['required', 'string'],
            'method' => ['nullable', 'in:qr_scan,manual'],
        ]);

        $result = $service->checkIn(
            strtoupper(trim($validated['ticket_code'])),
            $event,
            $request->user(),
            $validated['method'] ?? 'manual'
        );

        return response()->json($result);
    }
}
