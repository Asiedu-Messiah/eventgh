@extends('layouts.dashboard')

@section('sidebar-title', 'Admin')
@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('dashboard-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('admin.events.index') }}" class="text-decoration-none small text-muted"><i class="bi bi-arrow-left"></i> Back to all events</a>
            <h4 class="fw-bold mt-1 mb-0">Edit Event</h4>
            <div class="small text-muted">by {{ $event->organizer->organization_name }}</div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.events.update', $event) }}" class="card stat-card p-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label small">Event title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $event->title) }}" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label small">Category</label>
                <select name="event_category_id" class="form-select" required>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('event_category_id', $event->event_category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label small">Venue</label>
                <select name="venue_id" class="form-select" required>
                    @foreach ($venues as $venue)
                        <option value="{{ $venue->id }}" @selected(old('venue_id', $event->venue_id) == $venue->id)>{{ $venue->name }}, {{ $venue->city }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label small">Description</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description', $event->description) }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label small">Event date</label>
                <input type="date" name="event_date" class="form-control" value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label small">Start time</label>
                <input type="time" name="start_time" class="form-control" value="{{ old('start_time', \Carbon\Carbon::parse($event->start_time)->format('H:i')) }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label small">End time</label>
                <input type="time" name="end_time" class="form-control" value="{{ old('end_time', $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('H:i') : '') }}">
            </div>
        </div>

        <div class="row align-items-end">
            <div class="col-md-6 mb-3">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select" required>
                    @foreach (['draft' => 'Draft', 'published' => 'Published', 'cancelled' => 'Cancelled', 'completed' => 'Completed'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('status', $event->status) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" @checked(old('is_featured', $event->is_featured))>
                    <label class="form-check-label small" for="is_featured">Featured on homepage</label>
                </div>
            </div>
        </div>

        <hr class="my-3">
        <h6 class="fw-semibold mb-3">Ticket types</h6>
        <div id="ticket-rows">
            @foreach ($event->ticketTypes as $i => $type)
                <div class="row g-2 mb-2 ticket-row align-items-center">
                    <input type="hidden" name="ticket_types[{{ $i }}][id]" value="{{ $type->id }}">
                    <div class="col-md-4"><input type="text" name="ticket_types[{{ $i }}][name]" class="form-control" value="{{ old("ticket_types.$i.name", $type->name) }}" placeholder="e.g. Regular" required></div>
                    <div class="col-md-3"><input type="number" step="0.01" name="ticket_types[{{ $i }}][price]" class="form-control" value="{{ old("ticket_types.$i.price", $type->price) }}" placeholder="Price GH₵" required></div>
                    <div class="col-md-3"><input type="number" name="ticket_types[{{ $i }}][quantity_available]" class="form-control" value="{{ old("ticket_types.$i.quantity_available", $type->quantity_available) }}" placeholder="Quantity" min="{{ $type->quantity_sold }}" required></div>
                    <div class="col-md-2 small text-muted">{{ $type->quantity_sold }} sold</div>
                </div>
            @endforeach
        </div>
        <button type="button" id="add-ticket-row" class="btn btn-sm btn-outline-secondary mb-3">+ Add ticket type</button>
        <p class="small text-muted">Quantity can't be lowered below tickets already sold.</p>

        <button type="submit" class="btn btn-brand w-100">Save changes</button>
    </form>
@endsection

@push('scripts')
<script>
let newRowIndex = {{ $event->ticketTypes->count() }};

document.getElementById('add-ticket-row').addEventListener('click', function () {
    const wrapper = document.getElementById('ticket-rows');
    const row = document.createElement('div');
    row.className = 'row g-2 mb-2 ticket-row align-items-center';
    row.innerHTML = `
        <div class="col-md-4"><input type="text" name="ticket_types[${newRowIndex}][name]" class="form-control" placeholder="e.g. Regular" required></div>
        <div class="col-md-3"><input type="number" step="0.01" name="ticket_types[${newRowIndex}][price]" class="form-control" placeholder="Price GH₵" required></div>
        <div class="col-md-3"><input type="number" name="ticket_types[${newRowIndex}][quantity_available]" class="form-control" placeholder="Quantity" min="0" required></div>
        <div class="col-md-2 small text-muted">new</div>
    `;
    wrapper.appendChild(row);
    newRowIndex++;
});
</script>
@endpush
