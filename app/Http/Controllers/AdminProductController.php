<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminProductController extends Controller
{
    public $categories = [
        'Обезболивающие',
        'Противовоспалительные',
        'Спазмолитики',
        'Для пищеварения',
        'Адсорбенты',
        'Простуда и грипп',
        'Витамины и БАДы',
        'От кашля',
        'Для желудка и кишечника',
    ];

    public function checkAdmin()
    {
    if (!Auth::check()) {
        abort(403);
    }

    if (!Auth::user()->isAdmin()) {
        abort(403);
    }
    }

    public function index()
    {
        $this->checkAdmin();

        $products = Product::orderBy('id', 'desc')->get();

        return view('admin.products.index', ['products' => $products]);
    }

    public function create()
    {
        $this->checkAdmin();

        return view('admin.products.create', ['categories' => $this->categories]);
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->category = $request->category;
        $product->price = $request->price;
        $product->image = $request->image;
        $product->description = $request->description;
        $product->save();

        return redirect()->route('admin.products.index')->with('success', 'Товар добавлен');
    }

    public function edit(Product $product)
    {
        $this->checkAdmin();

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => $this->categories,
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $this->checkAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $product->name = $request->name;
        $product->category = $request->category;
        $product->price = $request->price;
        $product->image = $request->image;
        $product->description = $request->description;
        $product->save();

        return redirect()->route('admin.products.index')->with('success', 'Товар обновлён');
    }

    public function destroy(Product $product)
    {
        $this->checkAdmin();

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Товар удалён');
    }
}
