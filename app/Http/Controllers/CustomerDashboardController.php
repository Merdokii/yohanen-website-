<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\SavedDesign;
use Inertia\Inertia;
use Inertia\Response;

class CustomerDashboardController extends Controller
{
    public function index(): Response
    {
        $user = auth()->user();

        $stats = [
            'total_orders' => Order::where('user_id', $user->id)->count(),
            'pending_orders' => Order::where('user_id', $user->id)
                ->whereIn('status', ['draft', 'pending_payment', 'payment_pending_approval'])->count(),
            'completed_orders' => Order::where('user_id', $user->id)
                ->where('status', 'completed')->count(),
        ];

        $recent_orders = Order::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        $saved_designs = SavedDesign::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        return Inertia::render('Customer/Dashboard', [
            'stats' => $stats,
            'recentOrders' => $recent_orders,
            'savedDesigns' => $saved_designs,
        ]);
    }
}
