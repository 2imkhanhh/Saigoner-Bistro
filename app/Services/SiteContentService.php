<?php

namespace App\Services;

use App\Models\OpeningHour;
use App\Models\PageSection;
use App\Models\SiteSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SiteContentService
{
    public const CACHE_SETTINGS = 'bistro_site_settings';
    public const CACHE_HOURS = 'bistro_opening_hours';

    public static function settings(): array
    {
        return Cache::remember(self::CACHE_SETTINGS, 3600, function () {
            $rows = SiteSetting::query()->pluck('value', 'key')->toArray();

            if (isset($rows['culinary_tags']) && is_string($rows['culinary_tags'])) {
                $decoded = json_decode($rows['culinary_tags'], true);
                $rows['culinary_tags_array'] = is_array($decoded) ? $decoded : [];
            } else {
                $rows['culinary_tags_array'] = [];
            }

            return $rows;
        });
    }

    public static function openingHours()
    {
        return Cache::remember(self::CACHE_HOURS, 3600, function () {
            return OpeningHour::query()->orderBy('sort_order')->orderBy('id')->get();
        });
    }

    public static function sectionsForPage(string $pageSlug): array
    {
        return Cache::remember("bistro_sections_{$pageSlug}", 3600, function () use ($pageSlug) {
            return PageSection::query()
                ->where('page_slug', $pageSlug)
                ->get()
                ->keyBy('section_key')
                ->all();
        });
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_SETTINGS);
        Cache::forget(self::CACHE_HOURS);
        foreach (['home', 'menu', 'takeaway', 'contact'] as $slug) {
            Cache::forget("bistro_sections_{$slug}");
        }
    }

    public static function storeImage(UploadedFile $file, string $folder = 'uploads', ?string $oldPath = null): string
    {
        $path = $file->store($folder, 'public');
        self::deleteUploadedImage($oldPath);

        return 'storage/' . $path;
    }

    public static function deleteUploadedImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'storage/')) {
            return;
        }

        $relative = substr($path, strlen('storage/'));
        if ($relative !== '') {
            Storage::disk('public')->delete($relative);
        }
    }
}

