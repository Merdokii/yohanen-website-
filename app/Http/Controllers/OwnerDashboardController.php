<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Inertia\Inertia;
use Inertia\Response;

class OwnerDashboardController extends Controller
{
    public function index(): Response
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'payment_pending_approval')->count(),
            'in_progress_orders' => Order::where('status', 'in_progress')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total'),
            'monthly_revenue' => Order::where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->sum('total'),
        ];

        $recent_orders = Order::with('user', 'assignedClerk')->latest()->take(10)->get();

        return Inertia::render('Owner/Dashboard', [
            'stats' => $stats,
            'recentOrders' => $recent_orders,
        ]);
    }
}
