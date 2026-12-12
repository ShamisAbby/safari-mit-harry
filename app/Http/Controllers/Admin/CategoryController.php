<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = TourCategory::withCount('tours')->orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'name_de' => 'required|string|max:150',
            'slug' => 'nullable|string|max:150|unique:tour_categories',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'type' => 'required|in:safari,zanzibar',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name_de']);

        TourCategory::create($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Category created!');
    }

    public function edit(TourCategory $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, TourCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'name_de' => 'required|string|max:150',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'type' => 'required|in:safari,zanzibar',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated!');
    }

    public function destroy(TourCategory $category)
    {
        if ($category->tours()->count() > 0) {
            return back()->withErrors(['error' => 'Cannot delete category with tours.']);
        }
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted!');
    }
}
