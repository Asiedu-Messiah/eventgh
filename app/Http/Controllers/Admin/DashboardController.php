<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use App\Models\Organizer;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_events' => Event::count(),
            'total_organizers' => Organizer::count(),
            'pending_verifications' => Organizer::where('verified_status', 'pending')->count(),
            'platform_revenue' => Order::where('payment_status', 'paid')->sum('total'),
        ];

        $recentOrders = Order::with('event', 'attendee')->latest('purchased_at')->limit(8)->get();

        $revenueTrend = $this->revenueTrend();

        $topEvents = Event::withSum('ticketTypes as tickets_sold', 'quantity_sold')
            ->orderByDesc('tickets_sold')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'revenueTrend', 'topEvents'));
    }

    /**
     * Daily paid revenue for the last 30 days, zero-filled for days with no sales.
     */
    protected function revenueTrend(): array
    {
        $start = now()->subDays(29)->startOfDay();

        $byDay = Order::where('payment_status', 'paid')
            ->where('purchased_at', '>=', $start)
            ->selectRaw('DATE(purchased_at) as day, SUM(total) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $labels = [];
        $totals = [];

        for ($date = $start->copy(); $date <= now(); $date->addDay()) {
            $key = $date->toDateString();
            $labels[] = $date->format('M j');
            $totals[] = (float) ($byDay[$key] ?? 0);
        }

        return ['labels' => $labels, 'totals' => $totals];
    }
}
