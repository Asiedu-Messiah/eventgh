@extends('layouts.dashboard')

@section('sidebar-title', 'Organizer')
@section('sidebar')
    <a href="{{ route('organizer.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="{{ route('organizer.events.index') }}"><i class="bi bi-calendar-event me-2"></i>My Events</a>
    <a href="{{ route('organizer.events.create') }}" class="active"><i class="bi bi-plus-circle me-2"></i>New Event</a>
@endsection

@section('dashboard-content')
    <h4 class="fw-bold mb-4">Create New Event</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('organizer.events.store') }}" class="card stat-card p-4">
        @csrf
        <div class="mb-3">
            <label class="form-label small">Event title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label small">Category</label>
                <select name="event_category_id" class="form-select" required>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label small">Venue</label>
                <select name="venue_id" class="form-select" required>
                    @foreach ($venues as $venue)
                        <option value="{{ $venue->id }}">{{ $venue->name }}, {{ $venue->city }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label small">Description</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label small">Event date</label>
                <input type="date" name="event_date" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label small">Start time</label>
                <input type="time" name="start_time" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label small">End time</label>
                <input type="time" name="end_time" class="form-control">
            </div>
        </div>

        <hr class="my-3">
        <h6 class="fw-semibold mb-3">Ticket types</h6>
        <div id="ticket-rows">
            <div class="row g-2 mb-2 ticket-row">
                <div class="col-md-5"><input type="text" name="ticket_names[]" class="form-control" placeholder="e.g. Regular" required></div>
                <div class="col-md-3"><input type="number" step="0.01" name="ticket_prices[]" class="form-control" placeholder="Price GH₵" required></div>
                <div class="col-md-4"><input type="number" name="ticket_quantities[]" class="form-control" placeholder="Quantity" required></div>
            </div>
        </div>
        <button type="button" id="add-ticket-row" class="btn btn-sm btn-outline-secondary mb-3">+ Add ticket type</button>

        <button type="submit" class="btn btn-brand w-100">Create Event (as Draft)</button>
    </form>

<script>
document.getElementById('add-ticket-row').addEventListener('click', function () {
    const row = document.querySelector('.ticket-row').cloneNode(true);
    row.querySelectorAll('input').forEach(i => i.value = '');
    document.getElementById('ticket-rows').appendChild(row);
});
</script>
@endsection
