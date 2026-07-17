@extends('layouts.dashboard')

@section('sidebar-title', 'Admin')
@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('dashboard-content')
    <h4 class="fw-bold mb-4">All Events</h4>

    <div class="card stat-card p-4">
        <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Title</th><th>Organizer</th><th>Date</th><th>Status</th><th>Featured</th><th></th></tr></thead>
            <tbody>
            @foreach ($events as $event)
                <tr>
                    <td>{{ $event->title }}</td>
                    <td>{{ $event->organizer->organization_name }}</td>
                    <td>{{ $event->event_date->format('M j, Y') }}</td>
                    <td><span class="badge bg-{{ $event->status === 'published' ? 'success' : ($event->status === 'cancelled' ? 'danger' : 'secondary') }}">{{ $event->status }}</span></td>
                    <td>{{ $event->is_featured ? 'Yes' : 'No' }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-outline-brand">Edit</a>
                        <form method="POST" action="{{ route('admin.events.toggleFeatured', $event) }}" class="d-inline">
                            @csrf<button class="btn btn-sm btn-outline-secondary">Toggle Feature</button>
                        </form>
                        @if ($event->status !== 'cancelled')
                            <form method="POST" action="{{ route('admin.events.cancel', $event) }}" class="d-inline" data-confirm="Cancel &quot;{{ $event->title }}&quot;? Attendees won't be notified automatically.">
                                @csrf<button class="btn btn-sm btn-outline-danger">Cancel</button>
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
