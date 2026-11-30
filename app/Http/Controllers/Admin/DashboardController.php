<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'products' => Product::count(),
            'published' => Product::where('is_published', true)->count(),
            'categories' => Category::count(),
            'orders' => Order::count(),
            'revenue' => Order::where('status', '!=', 'iptal')->sum('total'),
            'subscribers' => NewsletterSubscriber::count(),
            'low_stock' => Product::where('stock', '<', 15)->count(),
        ];
        // ÖRNEK VERİ: Son 12 ay satış grafiği deterministik olarak üretilir, gerçek değildir.
        $months = ['Oca', 'Şub', 'Mar', 'Nis', 'May', 'Haz', 'Tem', 'Ağu', 'Eyl', 'Eki', 'Kas', 'Ara'];
        $sample = [];
        mt_srand(1965);
        foreach ($months as $i => $m) {
            $sample[] = ['label' => $m, 'value' => 18000 + (int) (sin($i / 1.7) * 9000) + mt_rand(0, 14000) + ($i > 7 ? 12000 : 0)];
        }
        $byCategory = Category::withSum('products as sold', 'sold_count')->orderByDesc('sold')->limit(6)->get();
        $recent = Order::latest()->limit(6)->get();
        $mostViewed = Product::orderByDesc('views')->limit(6)->get();

        return view('admin.dashboard', compact('stats', 'sample', 'byCategory', 'recent', 'mostViewed'));
    }
}
