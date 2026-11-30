<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\Product;
use App\Support\Uploads;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CollectionController extends Controller
{
    public function index()
    {
        return view('admin.collections.index', ['collections' => Collection::withCount('products')->orderBy('sort_order')->get()]);
    }

    public function create()
    {
        return view('admin.collections.form', ['collection' => new Collection(['is_active' => true, 'theme' => 'bordo']), 'products' => Product::orderBy('name')->get(['id', 'name', 'code']), 'selected' => []]);
    }

    public function edit(Collection $collection)
    {
        return view('admin.collections.form', ['collection' => $collection, 'products' => Product::orderBy('name')->get(['id', 'name', 'code']), 'selected' => $collection->products()->pluck('products.id')->all()]);
    }

    public function store(Request $request)
    {
        $this->save($request, new Collection);

        return redirect()->route('admin.collections.index')->with('success', 'Koleksiyon oluşturuldu.');
    }

    public function update(Request $request, Collection $collection)
    {
        $this->save($request, $collection);

        return redirect()->route('admin.collections.index')->with('success', 'Koleksiyon güncellendi.');
    }

    public function destroy(Collection $collection)
    {
        Uploads::delete($collection->image);
        $collection->delete();

        return back()->with('success', 'Koleksiyon silindi.');
    }

    private function save(Request $request, Collection $collection): void
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'slug' => ['nullable', 'string', 'max:140', 'alpha_dash', Rule::unique('collections', 'slug')->ignore($collection->id)],
            'tagline' => 'nullable|string|max:200',
            'description' => 'nullable|string|max:2000',
            'theme' => 'required|in:bordo,dark,red,light',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'products' => 'nullable|array',
            'products.*' => 'exists:products,id',
            'image_upload' => Uploads::RULE,
        ]);
        $collection->fill([
            'name' => $data['name'],
            'slug' => ($data['slug'] ?? null) ?: Str::slug($data['name']),
            'tagline' => $data['tagline'] ?? null,
            'description' => $data['description'] ?? null,
            'theme' => $data['theme'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);
        if ($request->hasFile('image_upload')) {
            Uploads::delete($collection->image);
            $collection->image = Uploads::store($request->file('image_upload'), 'collections');
        }
        $collection->save();
        $collection->products()->sync($data['products'] ?? []);
    }
}
