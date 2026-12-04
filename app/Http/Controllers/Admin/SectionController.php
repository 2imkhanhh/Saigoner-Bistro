<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSection;
use App\Services\SiteContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SectionController extends Controller
{
    public function index(): Response
    {
        $sections = PageSection::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->each(function (PageSection $section) {
                if (is_array($section->extra_data) && array_key_exists('stamp_bottom', $section->extra_data)) {
                    $extra = $section->extra_data;
                    unset($extra['stamp_bottom']);
                    $section->extra_data = $extra;
                }
            });

        return Inertia::render('Admin/Sections', [
            'sections' => $sections,
        ]);
    }

    public function update(Request $request, PageSection $section): RedirectResponse
    {
        $validated = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:500'],
            'subtitle' => ['nullable', 'string', 'max:2000'],
            'body' => ['nullable', 'string'],
            'cta_text' => ['nullable', 'string', 'max:120'],
            'extra_data' => ['nullable', 'array'],
            'image' => ['nullable', 'image', 'max:8192'],
        ]);

        $extraData = $validated['extra_data'] ?? $section->extra_data;
        if (is_array($extraData)) {
            unset($extraData['stamp_bottom']);
        }

        $payload = [
            'eyebrow' => $validated['eyebrow'] ?? null,
            'title' => $validated['title'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'body' => $validated['body'] ?? null,
            'cta_text' => $validated['cta_text'] ?? null,
            'extra_data' => $extraData,
        ];

        if ($request->hasFile('image')) {
            $payload['image_path'] = SiteContentService::storeImage(
                $request->file('image'),
                'sections',
                $section->image_path
            );
        }

        $section->update($payload);
        SiteContentService::clearCache();

        return back()->with('success', "Đã cập nhật khối: {$section->section_name}");
    }
}

