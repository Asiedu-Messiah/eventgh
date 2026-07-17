@extends('layouts.dashboard')

@section('sidebar-title', 'Organizer')
@section('sidebar')
    <a href="{{ route('organizer.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="{{ route('organizer.events.index') }}" class="active"><i class="bi bi-calendar-event me-2"></i>My Events</a>
@endsection

@section('dashboard-content')
    <h4 class="fw-bold mb-1">{{ $event->title }} — Attendees</h4>
    <p class="text-muted mb-4">{{ $tickets->count() }} tickets sold</p>

    <div class="card stat-card p-4">
        <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Attendee</th><th>Ticket Type</th><th>Code</th><th>Status</th></tr></thead>
            <tbody>
            @foreach ($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->attendee_name }}<div class="small text-muted">{{ $ticket->attendee_email }}</div></td>
                    <td>{{ $ticket->orderItem->ticketType->name }}</td>
                    <td class="font-monospace small">{{ $ticket->ticket_code }}</td>
                    <td>
                        @if ($ticket->status === 'checked_in')
                            <span class="badge bg-success">Checked in {{ $ticket->checked_in_at->format('g:i A') }}</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($ticket->status) }}</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    </div>
@endsection
