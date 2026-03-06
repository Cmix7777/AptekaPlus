<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category');
        $sort = $request->get('sort');

        $query = Product::query();

        if ($category) {
            $query->where('category', $category);
        }

        if ($sort === 'name_asc') {
            $query->orderBy('name', 'asc');
        } elseif ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $products = $query->get();

        $allCategories = Product::select('category')
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->sort()
            ->values();

        return view('catalog', [
            'products' => $products,
            'categories' => $allCategories,
            'currentCategory' => $category,
            'currentSort' => $sort,
        ]);
    }

    public function show(Product $product)
    {
        return view('product', ['product' => $product]);
    }
}
