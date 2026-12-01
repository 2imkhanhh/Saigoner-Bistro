<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuPage;
use App\Services\SiteContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MenuPageController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/MenuPages', [
            'menuPages' => MenuPage::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'max:10240'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        MenuPage::create([
            'title' => $validated['title'],
            'image_path' => SiteContentService::storeImage($request->file('image'), 'menu'),
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return back()->with('success', 'Đã thêm trang thực đơn mới.');
    }

    public function update(Request $request, MenuPage $menuPage): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:10240'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $payload = [
            'title' => $validated['title'],
            'sort_order' => $validated['sort_order'] ?? $menuPage->sort_order,
            'is_active' => $validated['is_active'] ?? $menuPage->is_active,
        ];

        if ($request->hasFile('image')) {
            $payload['image_path'] = SiteContentService::storeImage(
                $request->file('image'),
                'menu',
                $menuPage->image_path
            );
        }

        $menuPage->update($payload);

        return back()->with('success', 'Đã cập nhật trang thực đơn.');
    }

    public function destroy(MenuPage $menuPage): RedirectResponse
    {
        SiteContentService::deleteUploadedImage($menuPage->image_path);
        $menuPage->delete();

        return back()->with('success', 'Đã xóa trang thực đơn.');
    }
}

