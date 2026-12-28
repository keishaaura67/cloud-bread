<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        Category::create($request->validate(['name' => 'required|string|max:255|unique:categories,name']));

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $category->update($request->validate(['name' => 'required|string|max:255|unique:categories,name,'.$category->id]));

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->with('success', 'Tidak bisa dihapus, kategori masih punya produk.');
        }

        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}
