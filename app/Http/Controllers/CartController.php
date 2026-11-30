<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $lines = Cart::lines();
        $totals = Cart::totals($lines);

        return view('store.cart', compact('lines', 'totals'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'color' => 'nullable|string|max:60',
            'size' => 'nullable|string|max:30',
            'qty' => 'nullable|integer|min:1|max:10',
        ]);
        $product = Product::published()->findOrFail($data['product_id']);

        $colors = array_column($product->colors ?? [], 'name');
        $sizes = $product->sizes ?? [];
        $color = $data['color'] ?? ($colors[0] ?? null);
        $size = $data['size'] ?? (count($sizes) === 1 ? $sizes[0] : null);

        if ($colors && ! in_array($color, $colors, true)) {
            return back()->withErrors(['color' => 'Lütfen geçerli bir renk seçin.']);
        }
        if ($sizes && ! in_array($size, $sizes, true)) {
            return back()->withErrors(['size' => 'Lütfen beden / seçenek belirleyin.'])->withInput();
        }
        if ($product->stock < 1) {
            return back()->withErrors(['stock' => 'Bu ürün şu an stokta yok.']);
        }

        Cart::add($product, $color, $size, (int) ($data['qty'] ?? 1));

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'count' => Cart::count()]);
        }

        return back()->with('cart_added', $product->name);
    }

    public function update(Request $request, string $key)
    {
        $data = $request->validate(['qty' => 'required|integer|min:0|max:10']);
        Cart::update($key, $data['qty']);

        return redirect()->route('cart.index')->with('success', 'Sepet güncellendi.');
    }

    public function remove(string $key)
    {
        Cart::remove($key);

        return redirect()->route('cart.index')->with('success', 'Ürün sepetten çıkarıldı.');
    }
}
