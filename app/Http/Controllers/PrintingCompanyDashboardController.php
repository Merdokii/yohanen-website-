<?php

namespace App\Http\Controllers;

use App\Models\DeliveryRequest;
use Inertia\Inertia;
use Inertia\Response;

class PrintingCompanyDashboardController extends Controller
{
    public function index(): Response
    {
        $user = auth()->user();

        $requests = DeliveryRequest::where('printing_company_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        $stats = [
            'total_requests' => DeliveryRequest::where('printing_company_id', $user->id)->count(),
            'active_requests' => DeliveryRequest::where('printing_company_id', $user->id)
                ->whereIn('status', ['pending', 'approved', 'in_transit'])->count(),
            'completed_requests' => DeliveryRequest::where('printing_company_id', $user->id)
                ->where('status', 'completed')->count(),
            'bulk_orders' => DeliveryRequest::where('printing_company_id', $user->id)
                ->whereJsonLength('materials', '>', 1)->count(),
        ];

        return Inertia::render('PrintingCompany/Dashboard', [
            'stats' => $stats,
            'deliveryRequests' => $requests,
        ]);
    }
}
