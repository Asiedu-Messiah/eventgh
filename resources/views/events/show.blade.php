@extends('layouts.app')

@section('title', $event->title)

@section('content')
<div class="event-banner" style="height:280px; border-radius:0;">
    <h1 class="brand-font display-6">{{ $event->title }}</h1>
</div>

<div class="container my-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <span class="badge bg-light text-dark border mb-3">{{ $event->category->name }}</span>
            <h2 class="fw-bold mb-3">{{ $event->title }}</h2>

            <div class="d-flex flex-wrap gap-4 mb-4 text-muted">
                <div><i class="bi bi-calendar3 me-1"></i> {{ $event->event_date->format('l, F j, Y') }}</div>
                <div><i class="bi bi-clock me-1"></i> {{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }}</div>
                <div><i class="bi bi-geo-alt me-1"></i> {{ $event->venue->full_location }}</div>
            </div>

            <h5 class="fw-semibold mt-4 mb-2">About this event</h5>
            <p>{{ $event->description }}</p>

            <h5 class="fw-semibold mt-4 mb-2">Organized by</h5>
            <p class="text-muted">{{ $event->organizer->organization_name }}</p>

            @if ($similarEvents->count())
                <h5 class="fw-semibold mt-5 mb-3">You might also like</h5>
                <div class="row g-3">
                    @foreach ($similarEvents as $sim)
                        <div class="col-md-4">
                            <a href="{{ route('events.show', $sim->slug) }}" class="text-decoration-none text-reset">
                                <div class="event-card">
                                    <div class="event-banner" style="height:100px; font-size:.9rem;">{{ $sim->title }}</div>
                                    <div class="p-2 small">{{ $sim->event_date->format('M j') }}</div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card stat-card p-4 sticky-top" style="top: 90px;">
                <h5 class="fw-semibold mb-3">Tickets</h5>
                @foreach ($event->ticketTypes as $type)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <div>
                            <div class="fw-semibold">{{ $type->name }}</div>
                            <div class="small text-muted">{{ $type->remaining_quantity }} left</div>
                        </div>
                        <div class="fw-semibold">{{ $type->formatted_price }}</div>
                    </div>
                @endforeach

                @if ($event->event_date->isFuture() || $event->event_date->isToday())
                    <a href="{{ route('tickets.purchase', $event->slug) }}" class="btn btn-brand w-100 mt-4">Buy Tickets</a>
                @else
                    <button class="btn btn-secondary w-100 mt-4" disabled>Event has ended</button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
