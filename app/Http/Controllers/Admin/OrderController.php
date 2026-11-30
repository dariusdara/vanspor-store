<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $q = Order::withCount('items')->latest();
        if ($s = $request->input('q')) {
            $q->where(fn ($w) => $w->where('order_number', 'like', "%$s%")->orWhere('customer_name', 'like', "%$s%")->orWhere('customer_email', 'like', "%$s%"));
        }
        if ($st = $request->input('durum')) {
            $q->where('status', $st);
        }

        return view('admin.orders.index', ['orders' => $q->paginate(20)->withQueryString()]);
    }

    public function show(Order $order)
    {
        $order->load('items.product');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Order::STATUSES))]]);
        $order->update($data);

        return back()->with('success', 'Sipariş durumu güncellendi: '.$order->statusLabel());
    }

    public function cancel(Order $order)
    {
        $order->update(['status' => 'iptal']);

        return back()->with('success', 'Sipariş iptal edildi.');
    }
}
