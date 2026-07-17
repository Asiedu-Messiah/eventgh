<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Services\TicketPurchaseService;
use Illuminate\Http\Request;
use RuntimeException;

class TicketPurchaseController extends Controller
{
    public function create(string $slug)
    {
        $event = Event::where('slug', $slug)->published()->with('ticketTypes')->firstOrFail();

        return view('tickets.purchase', compact('event'));
    }

    public function store(Request $request, string $slug, TicketPurchaseService $service)
    {
        $event = Event::where('slug', $slug)->published()->with('ticketTypes')->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'payment_method' => ['required', 'in:momo,vodafone_cash,airteltigo'],
            'tickets' => ['required', 'array'],
            'tickets.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $selections = array_filter($validated['tickets'], fn ($qty) => $qty > 0);

        if (empty($selections)) {
            return back()->withErrors(['tickets' => 'Select at least one ticket.'])->withInput();
        }

        try {
            $order = $service->purchase(
                $event,
                [
                    'user_id' => auth()->id(),
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                ],
                $selections,
                $validated['payment_method']
            );
        } catch (RuntimeException $e) {
            return back()->withErrors(['tickets' => $e->getMessage()])->withInput();
        }

        return redirect()->route('tickets.confirmation', $order->order_number);
    }

    public function confirmation(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.ticketType', 'items.tickets', 'event.venue'])
            ->firstOrFail();

        return view('tickets.confirmation', compact('order'));
    }
}
