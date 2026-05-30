<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\SupportMessage;
use Illuminate\Http\Request;

class SupportMessageController extends Controller
{
    public function store(Request $request, Order $order)
    {
        $request->validate([
            'body' => 'required|string',
        ]);

        $user = auth()->user();

        // Ensure user is authorized to comment on this order
        if (!$user->hasRole('clerk') && !$user->hasRole('admin') && $order->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        // Determine recipient
        $recipientId = null;
        if ($user->hasRole('clerk') || $user->hasRole('admin')) {
            $recipientId = $order->user_id; // Clerk sending to Customer
        } else {
            $recipientId = $order->assigned_clerk_id; // Customer sending to Clerk
        }

        $message = SupportMessage::create([
            'sender_id' => $user->id,
            'recipient_id' => $recipientId,
            'order_id' => $order->id,
            'body' => $request->input('body'),
        ]);

        return back()->with('message', 'Message sent successfully.');
    }

    public function getOrderMessages(Order $order)
    {
        $user = auth()->user();
        if (!$user->hasRole('clerk') && !$user->hasRole('admin') && $order->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $messages = SupportMessage::where('order_id', $order->id)
            ->with(['sender:id,name', 'recipient:id,name'])
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json(['messages' => $messages]);
    }
}
