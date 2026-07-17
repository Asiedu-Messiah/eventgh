@extends('layouts.app')

@section('title', 'Become an Organizer')

@section('content')
<div class="container my-5" style="max-width:600px;">
    <h3 class="fw-bold mb-2">Become an Organizer</h3>
    <p class="text-muted mb-4">Apply to list events and sell tickets on EventGH. Your account will be reviewed before events go live.</p>

    <form method="POST" action="{{ route('organizer.register.store') }}" class="card stat-card p-4">
        @csrf
        <div class="mb-3">
            <label class="form-label small">Organization / Company name</label>
            <input type="text" name="organization_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label small">Phone number</label>
            <input type="text" name="phone" class="form-control" placeholder="+233 XX XXX XXXX" required>
        </div>
        <div class="mb-3">
            <label class="form-label small">MoMo number (for payouts)</label>
            <input type="text" name="momo_number" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label small">About your organization</label>
            <textarea name="bio" class="form-control" rows="3"></textarea>
        </div>
        <button class="btn btn-brand w-100" type="submit">Submit application</button>
    </form>
</div>
@endsection
