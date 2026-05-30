<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AdminProductManagementController extends Controller
{
    public function index(): Response
    {
        $categories = ProductCategory::orderBy('sort_order', 'asc')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'image_path' => $category->image_path,
                    'sort_order' => $category->sort_order,
                    'is_active' => $category->is_active,
                ];
            });

        $products = Product::with('category')
            ->orderBy('name')
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->description,
                    'base_price' => (float) $product->base_price,
                    'image_path' => $product->image_path,
                    'category_id' => $product->product_category_id,
                    'category_name' => $product->category?->name,
                    'supports_online_design' => $product->supports_online_design,
                    'print_options' => $product->print_options ?? [],
                    'is_active' => $product->is_active,
                ];
            });

        return Inertia::render('Admin/ProductManagement', [
            'categories' => $categories,
            'products' => $products,
        ]);
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:product_categories,slug'],
            'description' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:1024'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['name']);
        $slug = $this->ensureUniqueCategorySlug($slug);

        ProductCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image_path' => $validated['image_path'] ?? null,
            'sort_order' => $validated['sort_order'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return Redirect::route('admin.product-management')->with('success', 'Category created successfully.');
    }

    public function updateCategory(Request $request, ProductCategory $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:product_categories,slug,' . $category->id],
            'description' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:1024'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['name']);
        if ($slug !== $category->slug) {
            $slug = $this->ensureUniqueCategorySlug($slug, $category->id);
        }

        $category->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image_path' => $validated['image_path'] ?? null,
            'sort_order' => $validated['sort_order'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return Redirect::route('admin.product-management')->with('success', 'Category updated successfully.');
    }

    public function destroyCategory(ProductCategory $category)
    {
        $category->delete();

        return Redirect::route('admin.product-management')->with('success', 'Category removed successfully.');
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug'],
            'description' => ['nullable', 'string'],
            'product_category_id' => ['required', 'exists:product_categories,id'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'image_path' => ['nullable', 'string', 'max:1024'], // Keep for base thumbnail
            'supports_online_design' => ['boolean'],
            'sizes' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'variants' => ['nullable', 'array'],
            'variants.*.color_name' => ['required', 'string'],
            'variants.*.hex' => ['required', 'string'],
            'variants.*.front_image' => ['nullable'],
            'variants.*.back_image' => ['nullable'],
            'variants.*.left_image' => ['nullable'],
            'variants.*.right_image' => ['nullable'],
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['name']);
        $slug = $this->ensureUniqueProductSlug($slug);

        $processedVariants = [];
        if (!empty($validated['variants'])) {
            foreach ($validated['variants'] as $index => $variant) {
                $processed = [
                    'color_name' => $variant['color_name'],
                    'hex' => $variant['hex'],
                ];
                
                foreach (['front_image', 'back_image', 'left_image', 'right_image'] as $view) {
                    if (isset($variant[$view]) && $variant[$view] instanceof \Illuminate\Http\UploadedFile) {
                        $path = $variant[$view]->store('products/variants', 'public');
                        $processed[$view] = '/storage/' . $path;
                    } else {
                        $processed[$view] = null;
                    }
                }
                $processedVariants[] = $processed;
            }
        }

        Product::create([
            'product_category_id' => $validated['product_category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'base_price' => $validated['base_price'],
            'pricing_rules' => [],
            'print_options' => [
                'variants' => $processedVariants,
                'sizes' => $this->csvToArray($validated['sizes'] ?? ''),
            ],
            'image_path' => $validated['image_path'] ?? null,
            'supports_online_design' => $validated['supports_online_design'] ?? false,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return Redirect::route('admin.product-management')->with('success', 'Product created successfully.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug,' . $product->id],
            'description' => ['nullable', 'string'],
            'product_category_id' => ['required', 'exists:product_categories,id'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'image_path' => ['nullable', 'string', 'max:1024'],
            'supports_online_design' => ['boolean'],
            'sizes' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'variants' => ['nullable', 'array'],
            'variants.*.color_name' => ['required', 'string'],
            'variants.*.hex' => ['required', 'string'],
            'variants.*.front_image' => ['nullable'],
            'variants.*.back_image' => ['nullable'],
            'variants.*.left_image' => ['nullable'],
            'variants.*.right_image' => ['nullable'],
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['name']);
        if ($slug !== $product->slug) {
            $slug = $this->ensureUniqueProductSlug($slug, $product->id);
        }

        $processedVariants = [];
        $existingOptions = is_array($product->print_options) ? $product->print_options : [];
        $existingVariants = $existingOptions['variants'] ?? [];

        if (!empty($validated['variants'])) {
            foreach ($validated['variants'] as $index => $variant) {
                $processed = [
                    'color_name' => $variant['color_name'],
                    'hex' => $variant['hex'],
                ];
                
                foreach (['front_image', 'back_image', 'left_image', 'right_image'] as $view) {
                    if (isset($variant[$view]) && $variant[$view] instanceof \Illuminate\Http\UploadedFile) {
                        $path = $variant[$view]->store('products/variants', 'public');
                        $processed[$view] = '/storage/' . $path;
                    } elseif (isset($variant[$view]) && is_string($variant[$view])) {
                        // Keep existing string path if no new file is uploaded
                        $processed[$view] = $variant[$view];
                    } else {
                        // Attempt to carry over old image if we didn't receive anything and it existed
                        $processed[$view] = $existingVariants[$index][$view] ?? null;
                    }
                }
                $processedVariants[] = $processed;
            }
        }

        $product->update([
            'product_category_id' => $validated['product_category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'base_price' => $validated['base_price'],
            'print_options' => [
                'variants' => $processedVariants,
                'sizes' => $this->csvToArray($validated['sizes'] ?? ''),
            ],
            'image_path' => $validated['image_path'] ?? null,
            'supports_online_design' => $validated['supports_online_design'] ?? false,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return Redirect::route('admin.product-management')->with('success', 'Product updated successfully.');
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();

        return Redirect::route('admin.product-management')->with('success', 'Product removed successfully.');
    }

    private function ensureUniqueCategorySlug(string $slug, ?int $ignoreId = null): string
    {
        $original = $slug;
        $count = 1;

        while (ProductCategory::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }

    private function ensureUniqueProductSlug(string $slug, ?int $ignoreId = null): string
    {
        $original = $slug;
        $count = 1;

        while (Product::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }

    private function csvToArray(string $csv): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $csv))));
    }
}
