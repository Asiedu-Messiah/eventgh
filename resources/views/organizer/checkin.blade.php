@extends('layouts.dashboard')

@section('sidebar-title', 'Organizer')
@section('sidebar')
    <a href="{{ route('organizer.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="{{ route('organizer.events.index') }}"><i class="bi bi-calendar-event me-2"></i>My Events</a>
@endsection

@section('dashboard-content')
    <h4 class="fw-bold mb-1">{{ $event->title }} — Check-in</h4>
    <p class="text-muted mb-4"><span id="checked-count">{{ $checkedInCount }}</span> / {{ $totalTickets }} checked in</p>

    <div class="card stat-card p-4" style="max-width:500px;">
        <label class="form-label small">Enter or scan ticket code</label>
        <div class="input-group mb-3">
            <input type="text" id="ticket-code" class="form-control form-control-lg text-uppercase" placeholder="XXXX-XXXX-XXXX" autofocus>
            <button class="btn btn-brand" id="checkin-btn">Check In</button>
        </div>
        <div id="checkin-result"></div>
    </div>

    <p class="small text-muted mt-3">Note: a live camera QR scanner can be wired in with a JS library like <code>html5-qrcode</code> — this demo uses manual/keyboard-wedge scanner entry, which works with most USB/Bluetooth barcode scanners out of the box.</p>
@endsection

@push('scripts')
<script>
const input = document.getElementById('ticket-code');
const btn = document.getElementById('checkin-btn');
const result = document.getElementById('checkin-result');
const countEl = document.getElementById('checked-count');

async function doCheckin() {
    const code = input.value.trim();
    if (!code) return;

    const res = await fetch("{{ route('organizer.events.checkin.scan', $event) }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
        },
        body: JSON.stringify({ ticket_code: code, method: 'manual' }),
    });
    const data = await res.json();

    result.innerHTML = `<div class="alert alert-${data.success ? 'success' : 'warning'} mt-2">${data.message}</div>`;
    if (data.success) {
        countEl.textContent = parseInt(countEl.textContent) + 1;
    }
    input.value = '';
    input.focus();
}

btn.addEventListener('click', doCheckin);
input.addEventListener('keydown', e => { if (e.key === 'Enter') doCheckin(); });
</script>
@endpush
