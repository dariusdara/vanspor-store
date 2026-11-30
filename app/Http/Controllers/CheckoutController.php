<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function show()
    {
        $lines = Cart::lines();
        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Sepetiniz boş.');
        }

        return view('store.checkout', ['lines' => $lines, 'totals' => Cart::totals($lines)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|min:3|max:120',
            'customer_email' => 'required|email:rfc|max:160',
            'customer_phone' => ['required', 'string', 'max:30', 'regex:/^[0-9 +()\-]{10,20}$/'],
            'city' => 'required|string|max:80',
            'district' => 'nullable|string|max:80',
            'address' => 'required|string|min:10|max:500',
            'note' => 'nullable|string|max:500',
            'demo_ok' => 'accepted',
        ], [
            'demo_ok.accepted' => 'Devam etmek için bunun bir demo sipariş olduğunu onaylayın.',
            'customer_phone.regex' => 'Telefon numarası geçerli görünmüyor.',
        ]);

        $lines = Cart::lines();
        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Sepetiniz boş.');
        }
        $totals = Cart::totals($lines);

        $order = DB::transaction(function () use ($data, $lines, $totals) {
            $order = Order::create($data + [
                'order_number' => Order::generateNumber(),
                'subtotal' => $totals['subtotal'],
                'shipping' => $totals['shipping'],
                'total' => $totals['total'],
                'status' => 'beklemede',
                'is_demo' => true,
            ]);
            foreach ($lines as $l) {
                $order->items()->create([
                    'product_id' => $l->product->id,
                    'product_name' => $l->product->name,
                    'product_code' => $l->product->code,
                    'color' => $l->color,
                    'size' => $l->size,
                    'quantity' => $l->qty,
                    'unit_price' => $l->unit,
                    'line_total' => $l->total,
                ]);
                Product::whereKey($l->product->id)->update([
                    'sold_count' => DB::raw('sold_count + '.(int) $l->qty),
                ]);
            }

            return $order;
        });

        Cart::clear();
        session(['last_order' => $order->order_number]);

        return redirect()->route('checkout.success', $order->order_number);
    }

    public function success(string $number)
    {
        abort_unless(session('last_order') === $number, 404);
        $order = Order::with('items')->where('order_number', $number)->firstOrFail();

        return view('store.success', compact('order'));
    }
}
