<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Inertia\Inertia;
use Inertia\Response;

class AdminHomepageSettingController extends Controller
{
    /**
     * Display the settings management page.
     */
    public function index(): Response
    {
        // Load all settings into an associative array [key => value]
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        return Inertia::render('Admin/HomepageSettings', [
            'settings' => $settings,
        ]);
    }

    /**
     * Update the homepage settings.
     */
    public function update(Request $request)
    {
        $data = $request->validate([
            'hero' => 'nullable|array',
            'hero.image' => 'nullable|file|image|max:10240',
            'stats' => 'nullable|array',
            'partnersTitle' => 'nullable|string',
            'partners' => 'nullable|array',
            'partners.*.logo' => 'nullable|file|image|max:10240',
            'services' => 'nullable|array',
            'benefits' => 'nullable|array',
            'features' => 'nullable|array',
            'features.images' => 'nullable|array',
            'features.images.*' => 'nullable|file|image|max:10240',
            'processSteps' => 'nullable|array',
            'testimonials' => 'nullable|array',
            'testimonials.*.image' => 'nullable|file|image|max:10240',
            'portfolio' => 'nullable|array',
            'portfolio.*.image' => 'nullable|file|image|max:10240',
            'blogPosts' => 'nullable|array',
            'blogPosts.*.image' => 'nullable|file|image|max:10240',
            'faqs' => 'nullable|array',
            'newsletter' => 'nullable|array',
            'cta' => 'nullable|array',
            'footer' => 'nullable|array',
        ]);

        if (! empty($data['hero']) && $request->hasFile('hero.image')) {
            $data['hero']['image'] = $this->storeHomepageImage($request->file('hero.image'));
        }

        if (! empty($data['partners']) && is_array($data['partners'])) {
            foreach ($data['partners'] as $index => &$partner) {
                if ($request->hasFile("partners.$index.logo")) {
                    $partner['logo'] = $this->storeHomepageImage($request->file("partners.$index.logo"));
                }
            }
            unset($partner);
        }

        if (! empty($data['features']['images']) && is_array($data['features']['images'])) {
            foreach ($data['features']['images'] as $index => $image) {
                if ($request->hasFile("features.images.$index")) {
                    $data['features']['images'][$index] = $this->storeHomepageImage($request->file("features.images.$index"));
                }
            }
        }

        if (! empty($data['testimonials']) && is_array($data['testimonials'])) {
            foreach ($data['testimonials'] as $index => &$testimonial) {
                if ($request->hasFile("testimonials.$index.image")) {
                    $testimonial['image'] = $this->storeHomepageImage($request->file("testimonials.$index.image"));
                }
            }
            unset($testimonial);
        }

        if (! empty($data['portfolio']) && is_array($data['portfolio'])) {
            foreach ($data['portfolio'] as $index => &$item) {
                if ($request->hasFile("portfolio.$index.image")) {
                    $item['image'] = $this->storeHomepageImage($request->file("portfolio.$index.image"));
                }
            }
            unset($item);
        }

        if (! empty($data['blogPosts']) && is_array($data['blogPosts'])) {
            foreach ($data['blogPosts'] as $index => &$post) {
                if ($request->hasFile("blogPosts.$index.image")) {
                    $post['image'] = $this->storeHomepageImage($request->file("blogPosts.$index.image"));
                }
            }
            unset($post);
        }

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => is_array($value) ? 'array' : 'string']
            );
        }

        return redirect()->back()->with('success', 'Homepage settings updated successfully.');
    }

    private function storeHomepageImage(UploadedFile $file): string
    {
        $path = $file->store('homepage', 'public');
        return Storage::url($path);
    }
}
