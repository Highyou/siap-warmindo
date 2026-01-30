<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('user_id', auth()->id())
            ->withCount('menus')
            ->orderBy('order')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'order' => 'nullable|integer'
        ]);

        $validated['user_id'] = auth()->id();

        if (!isset($validated['order'])) {
            $validated['order'] = Category::where('user_id', auth()->id())->max('order') + 1;
        }

        Category::create($validated);

        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, Category $category)
    {
        // Check ownership
        if ($category->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'order' => 'nullable|integer'
        ]);

        $category->update($validated);

        return back()->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy(Category $category)
    {
        // Check ownership
        if ($category->user_id !== auth()->id()) {
            abort(403);
        }

        // Check if category has menus
        if ($category->menus()->count() > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki menu!');
        }

        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}
