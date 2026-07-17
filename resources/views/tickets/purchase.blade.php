@extends('layouts.app')

@section('title', 'Buy Tickets — ' . $event->title)

@section('content')
<div class="container my-5" style="max-width: 720px;">
    <a href="{{ route('events.show', $event->slug) }}" class="text-decoration-none small text-muted"><i class="bi bi-arrow-left"></i> Back to event</a>
    <h3 class="fw-bold mt-2 mb-4">{{ $event->title }}</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('tickets.purchase.store', $event->slug) }}">
        @csrf

        <div class="card stat-card p-4 mb-4">
            <h6 class="fw-semibold mb-3">1. Select tickets</h6>
            @foreach ($event->ticketTypes as $type)
                <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                    <div>
                        <div class="fw-semibold">{{ $type->name }}</div>
                        <div class="small text-muted">{{ $type->formatted_price }} · {{ $type->remaining_quantity }} available</div>
                    </div>
                    <input type="number" name="tickets[{{ $type->id }}]" min="0" max="{{ $type->remaining_quantity }}"
                        value="{{ old('tickets.' . $type->id, 0) }}" class="form-control" style="width:90px"
                        {{ $type->remaining_quantity <= 0 ? 'disabled' : '' }}>
                </div>
            @endforeach
        </div>

        <div class="card stat-card p-4 mb-4">
            <h6 class="fw-semibold mb-3">2. Your details</h6>
            <div class="mb-3">
                <label class="form-label small">Full name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name ?? '') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label small">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label small">Phone number</label>
                <input type="text" name="phone" class="form-control" placeholder="+233 XX XXX XXXX" value="{{ old('phone') }}" required>
            </div>
        </div>

        <div class="card stat-card p-4 mb-4">
            <h6 class="fw-semibold mb-3">3. Payment method</h6>
            <div class="row g-2">
                @foreach (['momo' => 'MTN MoMo', 'vodafone_cash' => 'Vodafone Cash', 'airteltigo' => 'AirtelTigo Money'] as $val => $label)
                    <div class="col-md-4">
                        <input type="radio" class="btn-check" name="payment_method" id="pm_{{ $val }}" value="{{ $val }}" {{ old('payment_method') === $val ? 'checked' : ($loop->first ? 'checked' : '') }} required>
                        <label class="btn btn-outline-secondary w-100" for="pm_{{ $val }}">{{ $label }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-brand btn-lg w-100">Complete Purchase</button>
    </form>
</div>
@endsection
