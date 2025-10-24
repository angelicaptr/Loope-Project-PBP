<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // Halaman index (render penuh)
    public function index(Request $request)
    {
        $query      = $request->get('search');
        $categoryId = $request->get('category_id');

        $products = Product::query()
            ->when($query, fn($q) =>
                $q->where('name', 'like', "%{$query}%")   // ← hanya pakai name
            )
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->with('category')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    // Endpoint AJAX live search
    public function search(Request $request)
    {
        $request->validate([
            'search'      => ['nullable','string','max:100'],
            'category_id' => ['nullable','integer']
        ]);

        $query      = $request->get('search');
        $categoryId = $request->get('category_id');

        $products = Product::query()
            ->when($query, fn($q) =>
                $q->where('name', 'like', "%{$query}%")   // ← hanya pakai name
            )
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->with('category')
            ->take(24)
            ->get();

        $html = view('partials.products', compact('products'))->render();

        return response()->json([
            'html'  => $html,
            'count' => $products->count(),
        ]);
    }
}
