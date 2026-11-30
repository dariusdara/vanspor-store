<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Support\Uploads;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = Product::with('category')->latest('id');
        if ($s = $request->input('q')) {
            $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('code', 'like', "%$s%"));
        }
        if ($c = $request->input('kategori')) {
            $q->where('category_id', $c);
        }
        if ($request->input('durum') === 'yayinda') {
            $q->where('is_published', true);
        } elseif ($request->input('durum') === 'taslak') {
            $q->where('is_published', false);
        }

        return view('admin.products.index', [
            'products' => $q->paginate(20)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product(['status' => 'DEMO', 'is_published' => true, 'stock' => 50]), 'categories' => Category::orderBy('name')->get(), 'collections' => Collection::orderBy('name')->get()]);
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get(), 'collections' => Collection::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $product = new Product;
        $this->save($request, $product);

        return redirect()->route('admin.products.edit', $product)->with('success', 'Ürün oluşturuldu.');
    }

    public function update(Request $request, Product $product)
    {
        $this->save($request, $product);

        return redirect()->route('admin.products.edit', $product)->with('success', 'Ürün güncellendi.');
    }

    public function destroy(Product $product)
    {
        foreach ((array) $product->images as $views) {
            foreach ((array) $views as $p) {
                Uploads::delete($p);
            }
        }
        Uploads::delete($product->main_image);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Ürün silindi.');
    }

    public function toggle(Product $product)
    {
        $product->update(['is_published' => ! $product->is_published]);

        return back()->with('success', $product->is_published ? 'Ürün yayına alındı.' : 'Ürün yayından kaldırıldı.');
    }

    private function save(Request $request, Product $product): void
    {
        $data = $request->validate([
            'name' => 'required|string|max:160',
            'code' => ['required', 'string', 'max:40', 'regex:/^[A-Za-z0-9\-]+$/', Rule::unique('products', 'code')->ignore($product->id)],
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'nullable|string|max:300',
            'description' => 'nullable|string|max:5000',
            'features_text' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0|max:999999',
            'old_price' => 'nullable|numeric|min:0|max:999999|gt:price',
            'stock' => 'required|integer|min:0|max:100000',
            'sizes_text' => 'nullable|string|max:300',
            'size_info' => 'nullable|string|max:300',
            'colors' => 'nullable|array|max:12',
            'colors.*.name' => 'nullable|string|max:40',
            'colors.*.hex' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'status' => 'required|in:DEMO,AKTİF,PASİF',
            'collections' => 'nullable|array',
            'collections.*' => 'exists:collections,id',
            'main_image_upload' => Uploads::RULE,
            'color_images' => 'nullable|array',
            'color_images.*' => 'nullable|array',
            'color_images.*.*' => Uploads::RULE,
        ], [
            'old_price.gt' => 'Eski fiyat, satış fiyatından yüksek olmalıdır.',
            'code.regex' => 'Ürün kodu yalnızca harf, rakam ve tire içerebilir.',
        ]);

        $colors = collect($data['colors'] ?? [])->filter(fn ($c) => ! empty($c['name']))
            ->map(fn ($c) => ['name' => trim($c['name']), 'hex' => strtoupper($c['hex'] ?? '#999999')])->values()->all();
        $images = $product->images ?? [];
        // silinen renklerin görsellerini düş
        $images = array_intersect_key($images, array_flip(array_column($colors, 'name')));
        foreach ($request->file('color_images', []) as $idx => $views) {
            $colorName = $colors[$idx]['name'] ?? null;
            if (! $colorName) {
                continue;
            }
            foreach ($views as $view => $file) {
                if ($file && in_array($view, ['front', 'back', 'detail'], true)) {
                    Uploads::delete($images[$colorName][$view] ?? null);
                    $images[$colorName][$view] = Uploads::store($file, 'products');
                }
            }
        }

        $product->fill([
            'name' => $data['name'],
            'code' => strtoupper($data['code']),
            'category_id' => $data['category_id'],
            'short_description' => $data['short_description'] ?? null,
            'description' => $data['description'] ?? null,
            'features' => array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $data['features_text'] ?? '')))),
            'price' => $data['price'],
            'old_price' => $data['old_price'] ?? null,
            'stock' => $data['stock'],
            'sizes' => array_values(array_filter(array_map('trim', explode(',', $data['sizes_text'] ?? '')))),
            'size_info' => $data['size_info'] ?? null,
            'colors' => $colors,
            'images' => $images,
            'status' => $data['status'],
            'is_published' => $request->boolean('is_published'),
            'is_featured' => $request->boolean('is_featured'),
            'is_new' => $request->boolean('is_new'),
            'is_bestseller' => $request->boolean('is_bestseller'),
        ]);
        if (! $product->slug || $product->isDirty('name')) {
            $slug = Str::slug($data['name']) ?: Str::lower($data['code']);
            $base = $slug;
            $i = 2;
            while (Product::where('slug', $slug)->where('id', '!=', $product->id ?? 0)->exists()) {
                $slug = $base.'-'.$i++;
            }
            $product->slug = $slug;
        }
        if ($request->hasFile('main_image_upload')) {
            Uploads::delete($product->main_image);
            $product->main_image = Uploads::store($request->file('main_image_upload'), 'products');
        } elseif (! $product->main_image && $colors && ($images[$colors[0]['name']]['front'] ?? null)) {
            $product->main_image = $images[$colors[0]['name']]['front'];
        }
        $product->save();
        $product->collections()->sync($data['collections'] ?? []);
    }
}
