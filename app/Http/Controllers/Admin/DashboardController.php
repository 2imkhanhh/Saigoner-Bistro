<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use App\Models\GalleryImage;
use App\Models\MenuPage;
use App\Models\PageSection;
use App\Models\Review;
use App\Models\SaigonTrait;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'sections' => PageSection::count(),
                'dishes' => Dish::count(),
                'menuPages' => MenuPage::count(),
                'gallery' => GalleryImage::count(),
                'traits' => SaigonTrait::count(),
                'reviews' => Review::count(),
            ],
        ]);
    }
}

