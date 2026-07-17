@extends('layouts.app')

@section('title', 'My Tickets')

@section('content')
<div class="container my-5">
    <h3 class="fw-bold mb-4">My Tickets</h3>

    @forelse ($orders as $order)
        <div class="card stat-card p-4 mb-4">
            <div class="d-flex justify-content-between flex-wrap mb-3">
                <div>
                    <h6 class="fw-semibold mb-1">{{ $order->event->title }}</h6>
                    <div class="small text-muted">
                        <i class="bi bi-calendar3 me-1"></i>{{ $order->event->event_date->format('D, M j, Y') }} ·
                        <i class="bi bi-geo-alt me-1"></i>{{ $order->event->venue->name }}, {{ $order->event->venue->city }}
                    </div>
                </div>
                <div class="text-end">
                    <div class="small text-muted">Order {{ $order->order_number }}</div>
                    <div class="fw-semibold">{{ $order->formatted_total }}</div>
                </div>
            </div>

            @foreach ($order->items as $item)
                @foreach ($item->tickets as $ticket)
                    <div class="ticket-stub p-3 mb-2 d-flex flex-wrap gap-2 justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-light text-dark border me-2">{{ $item->ticketType->name }}</span>
                            <span class="fw-semibold">{{ $ticket->attendee_name }}</span>
                            <div class="small text-muted font-monospace">{{ $ticket->ticket_code }}</div>
                        </div>
                        <div>
                            @if ($ticket->status === 'checked_in')
                                <span class="badge bg-success">Checked in</span>
                            @elseif ($ticket->status === 'cancelled')
                                <span class="badge bg-secondary">Cancelled</span>
                            @else
                                <span class="badge bg-brand" style="background:#4B2E83;">Valid</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    @empty
        <p class="text-muted">You haven't purchased any tickets yet. <a href="{{ route('events.index') }}">Browse events</a>.</p>
    @endforelse
</div>
@endsection
