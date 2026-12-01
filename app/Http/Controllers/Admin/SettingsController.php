<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OpeningHour;
use App\Models\SiteSetting;
use App\Services\SiteContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function index(): Response
    {
        $settings = SiteSetting::query()->orderBy('sort_order')->get();
        $hours = OpeningHour::query()->orderBy('sort_order')->orderBy('id')->get();

        return Inertia::render('Admin/Settings', [
            'settings' => $settings,
            'hours' => $hours,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'values' => ['required', 'array'],
            'culinary_tags' => ['nullable', 'array'],
            'culinary_tags.*' => ['nullable', 'string', 'max:80'],
            'images' => ['nullable', 'array'],
            'images.*' => ['nullable', 'image', 'max:5120'],
            'hours' => ['nullable', 'array'],
            'hours.*.id' => ['required', 'integer', 'exists:opening_hours,id'],
            'hours.*.day_label' => ['required', 'string', 'max:60'],
            'hours.*.hours_text' => ['required', 'string', 'max:60'],
            'hours.*.is_closed' => ['required', 'boolean'],
        ]);

        foreach ($data['values'] as $key => $value) {
            $setting = SiteSetting::where('key', $key)->first();
            if ($setting && ! in_array($setting->type, ['image', 'json'], true)) {
                $setting->update(['value' => $value]);
            }
        }

        if ($request->has('culinary_tags')) {
            $tags = array_values(array_filter(array_map(
                fn ($t) => trim((string) $t),
                $data['culinary_tags'] ?? []
            )));

            SiteSetting::where('key', 'culinary_tags')->update([
                'value' => json_encode($tags, JSON_UNESCAPED_UNICODE),
            ]);
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $file) {
                $setting = SiteSetting::where('key', $key)->where('type', 'image')->first();
                if ($setting && $file) {
                    $newPath = SiteContentService::storeImage($file, 'brand', $setting->value);
                    $setting->update(['value' => $newPath]);
                }
            }
        }

        if (! empty($data['hours'])) {
            foreach ($data['hours'] as $index => $hourRow) {
                OpeningHour::where('id', $hourRow['id'])->update([
                    'day_label' => $hourRow['day_label'],
                    'hours_text' => $hourRow['hours_text'],
                    'is_closed' => (bool) $hourRow['is_closed'],
                    'sort_order' => $index + 1,
                ]);
            }
        }

        SiteContentService::clearCache();

        return back()->with('success', 'Đã lưu cài đặt chung và giờ mở cửa.');
    }
}

