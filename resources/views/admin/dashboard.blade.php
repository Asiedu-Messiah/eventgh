@extends('layouts.dashboard')

@section('sidebar-title', 'Admin')
@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('dashboard-content')
    <h4 class="fw-bold mb-4">Platform Overview</h4>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card stat-card p-3"><div class="small text-muted">Total Events</div><div class="fs-3 fw-bold">{{ $stats['total_events'] }}</div></div></div>
        <div class="col-md-3"><div class="card stat-card p-3"><div class="small text-muted">Organizers</div><div class="fs-3 fw-bold">{{ $stats['total_organizers'] }}</div></div></div>
        <div class="col-md-3"><div class="card stat-card p-3"><div class="small text-muted">Pending Verifications</div><div class="fs-3 fw-bold">{{ $stats['pending_verifications'] }}</div></div></div>
        <div class="col-md-3"><div class="card stat-card p-3"><div class="small text-muted">Platform Revenue</div><div class="fs-3 fw-bold">GH₵ {{ number_format($stats['platform_revenue'], 2) }}</div></div></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card stat-card p-4 h-100">
                <h6 class="fw-semibold mb-3">Revenue — last 30 days</h6>
                <canvas id="revenue-chart" height="110"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card stat-card p-4 h-100">
                <h6 class="fw-semibold mb-3">Top events by tickets sold</h6>
                @forelse ($topEvents as $event)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div class="text-truncate me-2" style="max-width:70%;">{{ $event->title }}</div>
                        <div class="fw-semibold small">{{ $event->tickets_sold ?? 0 }}</div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No ticket sales yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card stat-card p-4">
        <h6 class="fw-semibold mb-3">Recent Orders</h6>
        <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Order</th><th>Event</th><th>Attendee</th><th>Total</th></tr></thead>
            <tbody>
            @foreach ($recentOrders as $order)
                <tr>
                    <td class="font-monospace small">{{ $order->order_number }}</td>
                    <td>{{ $order->event->title }}</td>
                    <td>{{ $order->attendee->name }}</td>
                    <td>{{ $order->formatted_total }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('revenue-chart'), {
    type: 'line',
    data: {
        labels: @json($revenueTrend['labels']),
        datasets: [{
            label: 'Revenue (GH₵)',
            data: @json($revenueTrend['totals']),
            borderColor: '#4B2E83',
            backgroundColor: 'rgba(75,46,131,0.1)',
            tension: 0.35,
            fill: true,
            pointRadius: 0,
        }],
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false } },
            y: { beginAtZero: true, ticks: { callback: v => 'GH₵' + v } },
        },
    },
});
</script>
@endpush
