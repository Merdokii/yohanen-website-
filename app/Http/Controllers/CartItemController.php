<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\SavedDesign;
use Illuminate\Http\Request;

class CartItemController extends Controller
{
    public function storeFromDesign(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'design_id' => 'nullable|exists:saved_designs,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $user = auth()->user();
        
        $cartItem = CartItem::create([
            'user_id' => $user->id,
            'product_id' => $request->input('product_id'),
            'saved_design_id' => $request->input('design_id'),
            'quantity' => $request->input('quantity', 1),
            'unit_price' => 0, // Should be calculated based on product logic
            'options' => $request->input('options', []),
        ]);

        return response()->json([
            'message' => 'Added to cart successfully',
            'cartItem' => $cartItem
        ]);
    }
}
