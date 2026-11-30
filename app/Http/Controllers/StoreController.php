<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Collection;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function home()
    {
        $banners = Banner::active()->get();
        $collections = Collection::active()->where('is_featured', true)->withCount('products')->get();
        $bestsellers = Product::published()->where('is_bestseller', true)->orderByDesc('sold_count')->limit(8)->get();
        $newArrivals = Product::published()->where('is_new', true)->latest('id')->limit(8)->get();
        $special = Collection::where('slug', '65-serisi')->with(['products' => fn ($q) => $q->published()->limit(4)])->first();
        $categories = Category::active()->withCount(['products' => fn ($q) => $q->published()])->get();

        return view('store.home', compact('banners', 'collections', 'bestsellers', 'newArrivals', 'special', 'categories'));
    }

    public function shop(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:80',
            'kategori' => 'nullable|string|max:140',
            'koleksiyon' => 'nullable|string|max:140',
            'sirala' => 'nullable|in:yeni,fiyat-artan,fiyat-azalan,populer',
            'min' => 'nullable|numeric|min:0',
            'max' => 'nullable|numeric|min:0',
        ]);
        $query = Product::published()->with('category');
        $category = null;
        $collection = null;
        if ($request->filled('kategori')) {
            $category = Category::where('slug', $request->kategori)->firstOrFail();
            $query->where('category_id', $category->id);
        }
        if ($request->filled('koleksiyon')) {
            $collection = Collection::where('slug', $request->koleksiyon)->firstOrFail();
            $query->whereHas('collections', fn ($q) => $q->where('collections.id', $collection->id));
        }
        if ($request->filled('q')) {
            $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $request->q).'%';
            $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('code', 'like', $term)->orWhere('short_description', 'like', $term));
        }
        if ($request->filled('min')) {
            $query->where('price', '>=', $request->min);
        }
        if ($request->filled('max')) {
            $query->where('price', '<=', $request->max);
        }
        match ($request->sirala) {
            'fiyat-artan' => $query->orderBy('price'),
            'fiyat-azalan' => $query->orderByDesc('price'),
            'populer' => $query->orderByDesc('sold_count'),
            default => $query->orderByDesc('is_featured')->latest('id'),
        };
        $products = $query->paginate(16)->withQueryString();
        $categories = Category::active()->withCount(['products' => fn ($q) => $q->published()])->get();
        $collections = Collection::active()->get();

        return view('store.shop', compact('products', 'categories', 'collections', 'category', 'collection'));
    }

    public function collection(Collection $collection)
    {
        abort_unless($collection->is_active, 404);
        $products = $collection->products()->published()->paginate(16);

        return view('store.collection', compact('collection', 'products'));
    }

    public function product(Product $product)
    {
        abort_unless($product->is_published, 404);
        $key = 'viewed.'.$product->id;
        if (! session()->has($key)) {
            $product->increment('views');
            session([$key => true]);
        }
        $product->load('category', 'collections');
        $similar = Product::published()->where('id', '!=', $product->id)
            ->where(fn ($q) => $q->where('category_id', $product->category_id)->orWhere('design', $product->design))
            ->inRandomOrder()->limit(4)->get();

        return view('store.product', compact('product', 'similar'));
    }

    public function newsletter(Request $request)
    {
        $data = $request->validate(['email' => 'required|email:rfc|max:160']);
        NewsletterSubscriber::firstOrCreate(['email' => mb_strtolower($data['email'])]);

        return back()->with('success', 'Bültene kaydoldunuz! (Demo: e-posta gönderimi yapılmaz.)');
    }

    public function about()
    {
        return view('store.about');
    }
}
