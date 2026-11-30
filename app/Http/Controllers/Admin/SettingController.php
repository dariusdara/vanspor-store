<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Uploads;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['s' => Setting::allCached()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'store_name' => 'required|string|max:80',
            'store_tagline' => 'nullable|string|max:120',
            'hero_slogan' => 'nullable|string|max:160',
            'announcement' => 'nullable|string|max:200',
            'contact_email' => 'nullable|email|max:160',
            'contact_phone' => 'nullable|string|max:40',
            'contact_address' => 'nullable|string|max:300',
            'instagram' => 'nullable|url|max:200',
            'x' => 'nullable|url|max:200',
            'youtube' => 'nullable|url|max:200',
            'tiktok' => 'nullable|url|max:200',
            'free_shipping_limit' => 'nullable|numeric|min:0|max:100000',
            'shipping_fee' => 'nullable|numeric|min:0|max:10000',
            'logo_upload' => Uploads::RULE,
        ]);
        foreach ($data as $k => $v) {
            if ($k !== 'logo_upload') {
                Setting::put($k, $v);
            }
        }
        if ($request->hasFile('logo_upload')) {
            Uploads::delete(Setting::get('logo'));
            Setting::put('logo', Uploads::store($request->file('logo_upload'), 'logo'));
        }
        if ($request->boolean('remove_logo')) {
            Uploads::delete(Setting::get('logo'));
            Setting::put('logo', null);
        }

        return back()->with('success', 'Ayarlar kaydedildi.');
    }
}
