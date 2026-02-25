<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LandingPageController extends Controller
{
    public function index()
    {
        $landingPages = LandingPage::withCount('orders')->latest()->paginate(10);
        return view('admin.landing-pages.index', compact('landingPages'));
    }

    public function create()
    {
        return view('admin.landing-pages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:landing_pages,slug|alpha_dash',
            'meta_pixel_id' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'cta_text' => 'nullable|string|max:255',
            'cta_whatsapp' => 'nullable|string|max:255',
            'footer_text' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['sections'] = LandingPage::defaultSections();
        $validated['is_active'] = $request->boolean('is_active', true);

        $landingPage = LandingPage::create($validated);

        return redirect()->route('admin.landing-pages.editor', $landingPage)
            ->with('success', 'Landing page berhasil dibuat! Silakan edit kontennya.');
    }

    public function edit(LandingPage $landingPage)
    {
        return view('admin.landing-pages.edit', compact('landingPage'));
    }

    /**
     * Visual block editor page.
     */
    public function editor(LandingPage $landingPage)
    {
        return view('admin.landing-pages.editor', compact('landingPage'));
    }

    /**
     * Save sections via AJAX from the visual editor.
     */
    public function saveSections(Request $request, LandingPage $landingPage)
    {
        $request->validate([
            'sections' => 'required|array',
        ]);

        $landingPage->update(['sections' => $request->sections]);

        return response()->json(['success' => true, 'message' => 'Sections berhasil disimpan!']);
    }

    /**
     * Save page-level settings via AJAX.
     */
    public function saveSettings(Request $request, LandingPage $landingPage)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|alpha_dash|unique:landing_pages,slug,' . $landingPage->id,
            'meta_pixel_id' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'cta_text' => 'nullable|string|max:255',
            'cta_whatsapp' => 'nullable|string|max:255',
            'footer_text' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $landingPage->update($validated);

        return response()->json(['success' => true, 'message' => 'Settings berhasil disimpan!']);
    }

    /**
     * Upload image via AJAX for the block editor.
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
        ]);

        $path = $request->file('image')->store('landing-pages', 'public');

        return response()->json([
            'success' => true,
            'path' => $path,
            'url' => Storage::url($path),
        ]);
    }

    public function update(Request $request, LandingPage $landingPage)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|alpha_dash|unique:landing_pages,slug,' . $landingPage->id,
            'meta_pixel_id' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'cta_text' => 'nullable|string|max:255',
            'cta_whatsapp' => 'nullable|string|max:255',
            'footer_text' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $landingPage->update($validated);

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing page berhasil diupdate!');
    }

    public function destroy(LandingPage $landingPage)
    {
        DB::transaction(function () use ($landingPage) {
            // Clean up images in sections
            if ($landingPage->sections) {
                foreach ($landingPage->sections as $section) {
                    $content = $section['content'] ?? [];
                    if (!empty($content['image'])) {
                        Storage::disk('public')->delete($content['image']);
                    }
                }
            }
            $landingPage->delete();
        });

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing page berhasil dihapus!');
    }

    /**
     * Export landing page as standalone HTML file.
     */
    public function exportHtml(LandingPage $landingPage)
    {
        // Render the show view to HTML string
        $html = view('landing.show', compact('landingPage'))->render();

        // Replace @vite CSS with Tailwind CDN
        $html = preg_replace(
            '/<link[^>]*vite[^>]*>/',
            '<script src="https://cdn.tailwindcss.com"></script>',
            $html
        );

        // Remove CSRF meta tag
        $html = preg_replace('/<meta\s+name="csrf-token"[^>]*>/', '', $html);

        // Remove form action & csrf field (make form non-functional in export)
        $html = preg_replace('/action="[^"]*"/', 'action="#"', $html);
        $html = preg_replace('/<input\s+type="hidden"\s+name="_token"[^>]*>/', '<!-- form disabled in export -->', $html);

        // Convert relative image paths (/storage/...) to absolute URLs
        $baseUrl = rtrim(config('app.url'), '/');
        $html = preg_replace_callback(
            '/src="(\/storage\/[^"]+)"/',
            function ($matches) use ($baseUrl) {
            $localPath = storage_path('app/public/' . str_replace('/storage/', '', $matches[1]));
            if (file_exists($localPath)) {
                $mime = mime_content_type($localPath);
                $data = base64_encode(file_get_contents($localPath));
                return 'src="data:' . $mime . ';base64,' . $data . '"';
            }
            return 'src="' . $baseUrl . $matches[1] . '"';
        },
            $html
        );

        $filename = 'landing-' . $landingPage->slug . '.html';

        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}