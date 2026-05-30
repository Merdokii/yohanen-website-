<?php

namespace App\Http\Controllers;

use App\Models\DesignCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AdminDesignCategoryManagementController extends Controller
{
    public function index(): Response
    {
        $categories = DesignCategory::orderBy('sort_order', 'asc')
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

        return Inertia::render('Admin/DesignCategoryManagement', [
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:design_categories,slug'],
            'description' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:1024'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['name']);
        $slug = $this->ensureUniqueSlug($slug);

        DesignCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image_path' => $validated['image_path'] ?? null,
            'sort_order' => $validated['sort_order'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return Redirect::route('admin.design-category-management')->with('success', 'Category created successfully.');
    }

    public function update(Request $request, DesignCategory $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:design_categories,slug,' . $category->id],
            'description' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:1024'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['name']);
        if ($slug !== $category->slug) {
            $slug = $this->ensureUniqueSlug($slug, $category->id);
        }

        $category->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image_path' => $validated['image_path'] ?? null,
            'sort_order' => $validated['sort_order'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return Redirect::route('admin.design-category-management')->with('success', 'Category updated successfully.');
    }

    public function destroy(DesignCategory $category)
    {
        $category->delete();

        return Redirect::route('admin.design-category-management')->with('success', 'Category removed successfully.');
    }

    private function ensureUniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $original = $slug;
        $count = 1;

        while (DesignCategory::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }
}
