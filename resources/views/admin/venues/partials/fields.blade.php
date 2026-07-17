@php $venue ??= null; @endphp
<div class="mb-3">
    <label class="form-label small">Venue name</label>
    <input type="text" name="name" class="form-control" value="{{ $venue->name ?? '' }}" required>
</div>
<div class="mb-3">
    <label class="form-label small">Address</label>
    <input type="text" name="address" class="form-control" value="{{ $venue->address ?? '' }}" required>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label small">City</label>
        <input type="text" name="city" class="form-control" value="{{ $venue->city ?? '' }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label small">Region</label>
        <input type="text" name="region" class="form-control" value="{{ $venue->region ?? '' }}" required>
    </div>
</div>
<div class="mb-1">
    <label class="form-label small">Capacity</label>
    <input type="number" name="capacity" class="form-control" min="1" value="{{ $venue->capacity ?? '' }}">
</div>
