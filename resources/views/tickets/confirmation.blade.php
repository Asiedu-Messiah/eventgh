@extends('layouts.app')

@section('title', 'Order Confirmed')

@section('content')
<div class="container my-5" style="max-width: 720px;">
    <div class="text-center mb-4">
        <i class="bi bi-check-circle-fill text-success" style="font-size:3rem;"></i>
        <h3 class="fw-bold mt-3">You're all set!</h3>
        <p class="text-muted">Order {{ $order->order_number }} · {{ $order->formatted_total }} paid via {{ str_replace('_', ' ', $order->payment_method) }}</p>
    </div>

    <h6 class="fw-semibold mb-3">{{ $order->event->title }}</h6>
    <p class="text-muted small mb-4">
        <i class="bi bi-calendar3 me-1"></i> {{ $order->event->event_date->format('l, F j, Y') }} ·
        <i class="bi bi-geo-alt me-1"></i> {{ $order->event->venue->name }}, {{ $order->event->venue->city }}
    </p>

    @foreach ($order->items as $item)
        @foreach ($item->tickets as $ticket)
            <div class="ticket-stub p-4 mb-3 d-flex flex-wrap gap-3 justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">{{ $item->ticketType->name }}</div>
                    <div class="fw-semibold">{{ $ticket->attendee_name }}</div>
                    <div class="fw-bold text-brand mt-1" style="letter-spacing:1px;">{{ $ticket->ticket_code }}</div>
                </div>
                <div class="text-center">
                    @if ($ticket->qr_code_path)
                        <img src="{{ asset('storage/' . $ticket->qr_code_path) }}" alt="QR code" style="width:90px;height:90px;">
                    @else
                        <div class="border rounded p-2 small text-muted">QR<br>{{ $ticket->ticket_code }}</div>
                    @endif
                </div>
            </div>
        @endforeach
    @endforeach

    <div class="alert alert-info small mt-4">
        A copy of these tickets is available anytime under <strong>My Tickets</strong> if you're logged in, or keep this confirmation page. Present the QR code at the entrance for check-in.
    </div>
</div>
@endsection
