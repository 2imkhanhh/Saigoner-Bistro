<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Services\SiteContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GalleryImageController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Gallery', [
            'images' => GalleryImage::query()
                ->orderBy('group_key')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'group_key' => ['required', 'in:home_about,home_kitchen,menu_gallery'],
            'caption' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'image', 'max:10240'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        GalleryImage::create([
            'group_key' => $validated['group_key'],
            'caption' => $validated['caption'] ?? null,
            'image_path' => SiteContentService::storeImage($request->file('image'), 'gallery'),
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return back()->with('success', 'Đã thêm ảnh vào thư viện.');
    }

    public function update(Request $request, GalleryImage $galleryImage): RedirectResponse
    {
        $validated = $request->validate([
            'group_key' => ['required', 'in:home_about,home_kitchen,menu_gallery'],
            'caption' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:10240'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $payload = [
            'group_key' => $validated['group_key'],
            'caption' => $validated['caption'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $galleryImage->sort_order,
            'is_active' => $validated['is_active'] ?? $galleryImage->is_active,
        ];

        if ($request->hasFile('image')) {
            $payload['image_path'] = SiteContentService::storeImage(
                $request->file('image'),
                'gallery',
                $galleryImage->image_path
            );
        }

        $galleryImage->update($payload);

        return back()->with('success', 'Đã cập nhật ảnh thư viện.');
    }

    public function destroy(GalleryImage $galleryImage): RedirectResponse
    {
        SiteContentService::deleteUploadedImage($galleryImage->image_path);
        $galleryImage->delete();

        return back()->with('success', 'Đã xóa ảnh khỏi thư viện.');
    }
}

