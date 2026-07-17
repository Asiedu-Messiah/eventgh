@extends('layouts.dashboard')

@section('sidebar-title', 'Organizer')
@section('sidebar')
    <a href="{{ route('organizer.dashboard') }}" class="active"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="{{ route('organizer.events.index') }}"><i class="bi bi-calendar-event me-2"></i>My Events</a>
    <a href="{{ route('organizer.events.create') }}"><i class="bi bi-plus-circle me-2"></i>New Event</a>
@endsection

@section('dashboard-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Welcome back, {{ $organizer->organization_name }}</h4>
        @if (! $organizer->isVerified())
            <span class="badge bg-warning text-dark">Verification pending</span>
        @endif
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <div class="small text-muted">Upcoming Events</div>
                <div class="fs-3 fw-bold">{{ $stats['upcoming_events'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <div class="small text-muted">Tickets Sold</div>
                <div class="fs-3 fw-bold">{{ $stats['tickets_sold'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <div class="small text-muted">Revenue this month</div>
                <div class="fs-3 fw-bold">GH₵ {{ number_format($stats['revenue'], 2) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <div class="small text-muted">Check-ins today</div>
                <div class="fs-3 fw-bold">{{ $stats['checkins_today'] }}</div>
            </div>
        </div>
    </div>

    <div class="card stat-card p-4">
        <h6 class="fw-semibold mb-3">Your events</h6>
        <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Event</th><th>Date</th><th>Status</th><th>Sold</th><th></th></tr></thead>
            <tbody>
            @foreach ($events as $event)
                <tr>
                    <td>{{ $event->title }}</td>
                    <td>{{ $event->event_date->format('M j, Y') }}</td>
                    <td><span class="badge bg-{{ $event->status === 'published' ? 'success' : 'secondary' }}">{{ $event->status }}</span></td>
                    <td>{{ $event->ticketTypes->sum('quantity_sold') }}</td>
                    <td class="text-end">
                        <a href="{{ route('organizer.events.checkin', $event) }}" class="btn btn-sm btn-outline-secondary">Check-in</a>
                        <a href="{{ route('organizer.events.attendees', $event) }}" class="btn btn-sm btn-outline-secondary">Attendees</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    </div>
@endsection
