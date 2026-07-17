@extends('layouts.dashboard')

@section('sidebar-title', 'Admin')
@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('dashboard-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Venues</h4>
        <button type="button" class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#new-venue">+ New Venue</button>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <div class="card stat-card p-4">
        <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Name</th><th>Location</th><th>Capacity</th><th>Events</th><th></th></tr></thead>
            <tbody>
            @forelse ($venues as $venue)
                <tr>
                    <td>{{ $venue->name }}</td>
                    <td>{{ $venue->address }}, {{ $venue->city }}, {{ $venue->region }}</td>
                    <td>{{ $venue->capacity ? number_format($venue->capacity) : '—' }}</td>
                    <td>{{ $venue->events_count }}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-brand" data-bs-toggle="modal" data-bs-target="#edit-venue-{{ $venue->id }}">Edit</button>
                        <form method="POST" action="{{ route('admin.venues.destroy', $venue) }}" class="d-inline" data-confirm="Delete venue &quot;{{ $venue->name }}&quot;?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" {{ $venue->events_count ? 'disabled title=Cannot delete a venue with events' : '' }}>Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted">No venues yet.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>

    {{-- New venue modal --}}
    <div class="modal fade" id="new-venue" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.venues.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">New Venue</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        @include('admin.venues.partials.fields')
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-brand">Create venue</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit modals --}}
    @foreach ($venues as $venue)
        <div class="modal fade" id="edit-venue-{{ $venue->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ route('admin.venues.update', $venue) }}">
                        @csrf @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">Edit {{ $venue->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            @include('admin.venues.partials.fields', ['venue' => $venue])
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-brand">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
