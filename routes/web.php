<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DishController;
use App\Http\Controllers\Admin\GalleryImageController;
use App\Http\Controllers\Admin\MenuPageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SaigonTraitController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

// Public Website (Blade + Bootstrap)
Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/menu', [PublicPageController::class, 'menu'])->name('menu');
Route::get('/take-away', [PublicPageController::class, 'takeaway'])->name('takeaway');
Route::get('/kontakt', [PublicPageController::class, 'contact'])->name('contact');

// Admin Panel (Inertia + Vue 3)
Route::prefix('admin')->name('admin.')->middleware(['inertia'])->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'create'])->name('login');
        Route::post('/login', [AuthController::class, 'store'])->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

        Route::get('/sections', [SectionController::class, 'index'])->name('sections.index');
        Route::post('/sections/{section}', [SectionController::class, 'update'])->name('sections.update');

        Route::get('/dishes', [DishController::class, 'index'])->name('dishes.index');
        Route::post('/dishes', [DishController::class, 'store'])->name('dishes.store');
        Route::put('/dishes/{dish}', [DishController::class, 'update'])->name('dishes.update');
        Route::delete('/dishes/{dish}', [DishController::class, 'destroy'])->name('dishes.destroy');

        Route::get('/menu-pages', [MenuPageController::class, 'index'])->name('menu-pages.index');
        Route::post('/menu-pages', [MenuPageController::class, 'store'])->name('menu-pages.store');
        Route::post('/menu-pages/{menuPage}', [MenuPageController::class, 'update'])->name('menu-pages.update');
        Route::delete('/menu-pages/{menuPage}', [MenuPageController::class, 'destroy'])->name('menu-pages.destroy');

        Route::get('/gallery', [GalleryImageController::class, 'index'])->name('gallery.index');
        Route::post('/gallery', [GalleryImageController::class, 'store'])->name('gallery.store');
        Route::post('/gallery/{galleryImage}', [GalleryImageController::class, 'update'])->name('gallery.update');
        Route::delete('/gallery/{galleryImage}', [GalleryImageController::class, 'destroy'])->name('gallery.destroy');

        Route::get('/traits', [SaigonTraitController::class, 'index'])->name('traits.index');
        Route::post('/traits', [SaigonTraitController::class, 'store'])->name('traits.store');
        Route::put('/traits/{saigonTrait}', [SaigonTraitController::class, 'update'])->name('traits.update');
        Route::delete('/traits/{saigonTrait}', [SaigonTraitController::class, 'destroy'])->name('traits.destroy');

        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
        Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::get('/account', [ProfileController::class, 'edit'])->name('account.edit');
        Route::put('/account', [ProfileController::class, 'update'])->name('account.update');
    });
});
