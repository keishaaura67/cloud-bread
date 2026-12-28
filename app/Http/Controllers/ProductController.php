<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $products = Product::with('category')
            ->when($request->query('category'), fn ($query, $name) =>
                $query->whereRelation('category', 'name', $name))
            ->latest()->get();

        $categories = \App\Models\Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }
}
