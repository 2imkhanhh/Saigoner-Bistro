<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DishController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Dishes', [
            'dishes' => Dish::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category_tag' => ['required', 'string', 'max:100'],
            'price_text' => ['nullable', 'string', 'max:50'],
            'show_on_home' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        Dish::create($validated);

        return back()->with('success', 'Đã thêm món ăn mới.');
    }

    public function update(Request $request, Dish $dish): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category_tag' => ['required', 'string', 'max:100'],
            'price_text' => ['nullable', 'string', 'max:50'],
            'show_on_home' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $dish->update($validated);

        return back()->with('success', 'Đã cập nhật món ăn.');
    }

    public function destroy(Dish $dish): RedirectResponse
    {
        $dish->delete();

        return back()->with('success', 'Đã xóa món ăn.');
    }
}

