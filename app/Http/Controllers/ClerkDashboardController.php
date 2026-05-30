<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Inertia\Inertia;
use Inertia\Response;

class ClerkDashboardController extends Controller
{
    public function index(): Response
    {
        $user = auth()->user();

        $stats = [
            'assigned_orders' => Order::where('assigned_clerk_id', $user->id)->count(),
            'pending_approval' => Order::where('assigned_clerk_id', $user->id)
                ->where('status', 'payment_pending_approval')->count(),
            'in_progress' => Order::where('assigned_clerk_id', $user->id)
                ->where('status', 'in_progress')->count(),
            'completed_today' => Order::where('assigned_clerk_id', $user->id)
                ->where('status', 'completed')
                ->whereDate('completed_at', today())->count(),
        ];

        $assigned_orders = Order::where('assigned_clerk_id', $user->id)
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        return Inertia::render('Clerk/Dashboard', [
            'stats' => $stats,
            'assignedOrders' => $assigned_orders,
        ]);
    }
}
