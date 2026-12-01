<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SaigonTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SaigonTraitController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Traits', [
            'traits' => SaigonTrait::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'number_label' => ['required', 'string', 'max:10'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        SaigonTrait::create($validated);

        return back()->with('success', 'Đã thêm thẻ đặc trưng mới.');
    }

    public function update(Request $request, SaigonTrait $saigonTrait): RedirectResponse
    {
        $validated = $request->validate([
            'number_label' => ['required', 'string', 'max:10'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $saigonTrait->update($validated);

        return back()->with('success', 'Đã cập nhật thẻ đặc trưng.');
    }

    public function destroy(SaigonTrait $saigonTrait): RedirectResponse
    {
        $saigonTrait->delete();

        return back()->with('success', 'Đã xóa thẻ đặc trưng.');
    }
}

