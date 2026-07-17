@extends('layouts.dashboard')

@section('sidebar-title', 'Organizer')
@section('sidebar')
    <a href="{{ route('organizer.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="{{ route('organizer.events.index') }}" class="active"><i class="bi bi-calendar-event me-2"></i>My Events</a>
    <a href="{{ route('organizer.events.create') }}"><i class="bi bi-plus-circle me-2"></i>New Event</a>
@endsection

@section('dashboard-content')
    <div class="d-flex justify-content-between mb-4">
        <h4 class="fw-bold">My Events</h4>
        <a href="{{ route('organizer.events.create') }}" class="btn btn-brand">+ New Event</a>
    </div>

    <div class="card stat-card p-4">
        <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Title</th><th>Category</th><th>Venue</th><th>Date</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach ($events as $event)
                <tr>
                    <td>{{ $event->title }}</td>
                    <td>{{ $event->category->name }}</td>
                    <td>{{ $event->venue->name }}</td>
                    <td>{{ $event->event_date->format('M j, Y') }}</td>
                    <td><span class="badge bg-{{ $event->status === 'published' ? 'success' : 'secondary' }}">{{ $event->status }}</span></td>
                    <td class="text-end">
                        @if ($event->status === 'draft')
                            <form method="POST" action="{{ route('organizer.events.publish', $event) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-brand">Publish</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
        {{ $events->links() }}
    </div>
@endsection
