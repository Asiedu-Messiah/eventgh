<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class MyTicketsController extends Controller
{
    public function index(Request $request)
    {
        $attendee = $request->user()->attendee;

        $orders = $attendee
            ? Order::where('attendee_id', $attendee->id)
                ->with(['event.venue', 'items.ticketType', 'items.tickets'])
                ->latest('purchased_at')
                ->get()
            : collect();

        return view('attendee.my-tickets', compact('orders'));
    }
}
