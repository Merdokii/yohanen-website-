<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Inertia\Inertia;
use Inertia\Response;

class PublicPageController extends Controller
{
    public function products(?string $category = null): Response
    {
        $categories = ProductCategory::with(['products' => function ($query) {
            $query->where('is_active', true)->orderBy('name');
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
                        'is_active' => $product->is_active,
                    ];
                })->values(),
            ];
        });

        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->description,
                    'base_price' => (float) $product->base_price,
                    'image_path' => $this->getFirstProductImage($product) ?? $product->image_path,
                    'category_name' => $product->category?->name,
                    'category_slug' => $product->category?->slug,
                    'is_active' => $product->is_active,
                ];
            });

        return Inertia::render('Products', [
            'activeCategory' => $category,
            'categories' => $categories,
            'products' => $products,
        ]);
    }

    public function productDetails(string $slug): Response
    {
        $product = Product::with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return Inertia::render('ProductDetails', [
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'longDescription' => $product->description,
                'basePrice' => (float) $product->base_price,
                'category' => $product->category?->name,
                'category_slug' => $product->category?->slug,
                'format' => $product->print_options['format'] ?? 'Digital print ready',
                'material' => $product->print_options['material'] ?? 'Premium stock',
                'colors' => isset($product->print_options['variants']) 
                            ? array_column($product->print_options['variants'], 'color_name') 
                            : ($product->print_options['colors'] ?? ['Black', 'White']),
                'sizes' => $product->print_options['sizes'] ?? ['S', 'M', 'L', 'XL'],
                'images' => $this->getProductImages($product),
                'supportsOnlineDesign' => $product->supports_online_design,
                'printOptions' => $product->print_options ?? [],
                'isActive' => $product->is_active,
            ],
        ]);
    }

    private function getProductImages(Product $product): array
    {
        $images = [];

        if (!empty($product->image_path)) {
            $images[] = $product->image_path;
        }

        $variants = $product->print_options['variants'] ?? [];
        if (is_array($variants)) {
            foreach ($variants as $variant) {
                foreach (['front_image', 'back_image', 'left_image', 'right_image'] as $view) {
                    if (!empty($variant[$view]) && !in_array($variant[$view], $images, true)) {
                        $images[] = $variant[$view];
                    }
                }
            }
        }

        return array_values(array_filter($images));
    }

    private function getFirstProductImage(Product $product): ?string
    {
        $images = $this->getProductImages($product);
        return $images[0] ?? null;
    }

    public function publicPage(string $page): Response
    {
        return Inertia::render(match ($page) {
            'design-online' => 'DesignOnline',
            'for-printers' => 'ForPrinters',
            'how-it-works' => 'HowItWorks',
            'about' => 'About',
            default => 'Home',
        });
    }
}
