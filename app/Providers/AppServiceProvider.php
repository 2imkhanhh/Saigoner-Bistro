<?php

namespace App\Providers;

use App\Services\SiteContentService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['layouts.app', 'partials.*', 'pages.*'], function ($view) {
            try {
                $settings = SiteContentService::settings();
                $hours = SiteContentService::openingHours();
            } catch (Throwable) {
                $settings = ['culinary_tags_array' => []];
                $hours = collect();
            }

            $view->with('siteSettings', $settings);
            $view->with('globalHours', $hours);
        });
    }
}
