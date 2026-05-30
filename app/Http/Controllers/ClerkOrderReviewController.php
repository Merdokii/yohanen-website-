<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Inertia\Inertia;
use Illuminate\Http\Request;

class ClerkOrderReviewController extends Controller
{
    public function show(Order $order)
    {
        $order->load(['user', 'assignedClerk']);
        
        // Since we store items as JSON, we don't strictly need to load relations if we just use the JSON,
        // but if items contain saved_design_id, we might need to fetch the design previews.
        // For simplicity, we pass the order directly.

        return Inertia::render('Clerk/OrderReview', [
            'order' => $order,
        ]);
    }

    public function approve(Order $order)
    {
        $order->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return back()->with('message', 'Order approved successfully.');
    }

    public function reject(Request $request, Order $order)
    {
        $request->validate(['reason' => 'required|string']);
        
        $order->update([
            'status' => 'payment_pending_approval', // Or another appropriate status like 'rejected' or 'changes_requested'
            'notes' => $order->notes . "\nRejected Reason: " . $request->reason,
        ]);

        return back()->with('message', 'Order rejected.');
    }
}
