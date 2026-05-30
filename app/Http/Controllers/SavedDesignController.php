<?php

namespace App\Http\Controllers;

use App\Models\SavedDesign;
use Illuminate\Http\Request;

class SavedDesignController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'design_payload' => 'required|array',
            'preview_image' => 'required|string', // base64 string
        ]);

        $user = auth()->user();

        // Save preview image to storage
        $previewPath = null;
        if ($request->filled('preview_image')) {
            $base64 = $request->input('preview_image');
            $imageParts = explode(';base64,', $base64);
            if (count($imageParts) === 2) {
                $decoded = base64_decode($imageParts[1]);
                $filename = 'designs/preview_' . uniqid() . '.png';
                \Illuminate\Support\Facades\Storage::disk('public')->put($filename, $decoded);
                $previewPath = $filename;
            }
        }

        $design = SavedDesign::create([
            'user_id' => $user->id,
            'product_id' => $request->input('product_id'),
            'name' => $request->input('name'),
            'design_payload' => $request->input('design_payload'),
            'preview_path' => $previewPath,
        ]);

        return response()->json([
            'message' => 'Design saved successfully',
            'design' => $design
        ]);
    }
}
