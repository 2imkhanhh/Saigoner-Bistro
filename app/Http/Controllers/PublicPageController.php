<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Models\GalleryImage;
use App\Models\MenuPage;
use App\Models\Review;
use App\Models\SaigonTrait;
use App\Services\SiteContentService;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function home(): View
    {
        $sections = SiteContentService::sectionsForPage('home');

        return view('pages.home', [
            'sections' => $sections,
            'dishes' => Dish::query()
                ->where('is_active', true)
                ->where('show_on_home', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'aboutGallery' => GalleryImage::query()
                ->where('group_key', 'home_about')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'kitchenGallery' => GalleryImage::query()
                ->where('group_key', 'home_kitchen')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'traits' => SaigonTrait::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'reviews' => Review::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function menu(): View
    {
        return view('pages.menu', [
            'sections' => SiteContentService::sectionsForPage('menu'),
            'menuPages' => MenuPage::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'menuGallery' => GalleryImage::query()
                ->where('group_key', 'menu_gallery')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function takeaway(): View
    {
        return view('pages.takeaway', [
            'sections' => SiteContentService::sectionsForPage('takeaway'),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'sections' => SiteContentService::sectionsForPage('contact'),
            'openingHours' => SiteContentService::openingHours(),
        ]);
    }
}

