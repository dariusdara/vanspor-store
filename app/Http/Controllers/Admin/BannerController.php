<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Support\Uploads;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        return view('admin.banners.index', ['banners' => Banner::orderBy('sort_order')->get()]);
    }

    public function create()
    {
        return view('admin.banners.form', ['banner' => new Banner(['is_active' => true, 'theme' => 'dark'])]);
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.form', compact('banner'));
    }

    public function store(Request $request)
    {
        $banner = new Banner(['sort_order' => (Banner::max('sort_order') ?? -1) + 1]);
        $this->save($request, $banner);

        return redirect()->route('admin.banners.index')->with('success', 'Banner eklendi.');
    }

    public function update(Request $request, Banner $banner)
    {
        $this->save($request, $banner);

        return redirect()->route('admin.banners.index')->with('success', 'Banner güncellendi.');
    }

    public function destroy(Banner $banner)
    {
        Uploads::delete($banner->image);
        $banner->delete();

        return back()->with('success', 'Banner silindi.');
    }

    public function move(Banner $banner, string $direction)
    {
        $list = Banner::orderBy('sort_order')->orderBy('id')->get()->values();
        $idx = $list->search(fn ($b) => $b->id === $banner->id);
        $swap = $direction === 'yukari' ? $idx - 1 : $idx + 1;
        if ($swap >= 0 && $swap < $list->count()) {
            $tmp = $list[$swap];
            $list[$swap] = $list[$idx];
            $list[$idx] = $tmp;
        }
        foreach ($list as $i => $b) {
            $b->update(['sort_order' => $i]);
        }

        return back()->with('success', 'Banner sırası güncellendi.');
    }

    private function save(Request $request, Banner $banner): void
    {
        $data = $request->validate([
            'eyebrow' => 'nullable|string|max:120',
            'title' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:400',
            'button_text' => 'nullable|string|max:60',
            'button_url' => ['nullable', 'string', 'max:300', 'regex:/^(\/[^\s]*|https?:\/\/[^\s]+)$/'],
            'theme' => 'required|in:dark,light',
            'image_upload' => Uploads::RULE,
        ], ['button_url.regex' => 'Bağlantı "/" ile başlamalı veya http(s):// adresi olmalı.']);
        $banner->fill($data + ['is_active' => $request->boolean('is_active')]);
        $banner->is_active = $request->boolean('is_active');
        if ($request->hasFile('image_upload')) {
            Uploads::delete($banner->image);
            $banner->image = Uploads::store($request->file('image_upload'), 'banners');
        }
        $banner->save();
    }
}
