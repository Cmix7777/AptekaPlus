<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::where('user_id', Auth::id())
            ->with('product')
            ->get();
        
        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });
        
        return view('cart', compact('cartItems', 'total'));
    }

    public function add(Product $product)
    {
        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();
        
        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => 1
            ]);
        }
        
        return redirect()->back()->with('success', 'Товар добавлен в корзину');
    }

    public function remove($id)
    {
        CartItem::where('user_id', Auth::id())
            ->where('id', $id)
            ->delete();
        
        return redirect()->route('cart.index')->with('success', 'Товар удалён');
    }

    public function clear()
    {
        CartItem::where('user_id', Auth::id())->delete();
        
        return redirect()->route('cart.index')->with('success', 'Корзина очищена');
    }
}