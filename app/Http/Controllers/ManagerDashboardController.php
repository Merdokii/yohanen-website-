<?php

namespace App\Http\Controllers;

use App\Models\DeliveryRequest;
use App\Models\Order;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class ManagerDashboardController extends Controller
{
    public function index(): Response
    {
        $stats = [
            'active_orders' => Order::whereIn('status', ['approved', 'in_progress'])->count(),
            'delivery_requests' => DeliveryRequest::whereIn('status', ['pending', 'approved', 'in_transit'])->count(),
            'customers' => User::role('customer')->count(),
            'printing_companies' => User::role('printing_company')->count(),
        ];

        return Inertia::render('Manager/Dashboard', [
            'stats' => $stats,
            'recentOrders' => Order::with('user')->latest()->take(10)->get(),
        ]);
    }
}
