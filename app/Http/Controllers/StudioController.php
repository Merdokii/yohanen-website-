<?php

namespace App\Http\Controllers;

use App\Models\DesignCategory;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StudioController extends Controller
{
    public function index(Request $request): Response
    {
        $categories = DesignCategory::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'image_path' => $category->image_path,
                ];
            });

        $productCategories = ProductCategory::with(['products' => function ($query) {
                $query->where('is_active', true)->orderBy('name', 'asc');
            }])
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'image_path' => $category->image_path,
                    'product_count' => $category->products->count(),
                    'products' => $category->products->map(function ($product) {
                        return [
                            'id' => $product->id,
                            'name' => $product->name,
                            'slug' => $product->slug,
                            'description' => $product->description,
                            'base_price' => (float) $product->base_price,
                            'image_path' => $product->image_path,
                            'category_name' => $product->category?->name,
                            'category_slug' => $product->category?->slug,
                            'print_options' => $product->print_options ?? [],
                            'supports_online_design' => $product->supports_online_design,
                            'is_active' => $product->is_active,
                        ];
                    })->values(),
                ];
            });

        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->description,
                    'base_price' => (float) $product->base_price,
                    'image_path' => $product->image_path,
                    'category_name' => $product->category?->name,
                    'category_slug' => $product->category?->slug,
                    'print_options' => $product->print_options ?? [],
                    'supports_online_design' => $product->supports_online_design,
                    'is_active' => $product->is_active,
                ];
            });

        $loadedDesign = null;
        if ($request->has('design') && auth()->check()) {
            $design = \App\Models\SavedDesign::where('id', $request->query('design'))
                        ->where('user_id', auth()->id())
                        ->first();
            if ($design) {
                $loadedDesign = [
                    'id' => $design->id,
                    'product_id' => $design->product_id,
                    'name' => $design->name,
                    'design_payload' => $design->design_payload,
                ];
            }
        }

        return Inertia::render('Studio', [
            'categories' => $categories,
            'productCategories' => $productCategories,
            'products' => $products,
            'selectedProductSlug' => $request->query('product'),
            'loadedDesign' => $loadedDesign,
        ]);
    }
}
