<?php

if (! function_exists('tl')) {
    function tl($amount): string
    {
        return number_format((float) $amount, 2, ',', '.').' ₺';
    }
}

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return \App\Models\Setting::get($key, $default);
    }
}

if (! function_exists('media')) {
    /** Public dosya adresi + değişiklik zamanı sürümü; dosya güncellenince tarayıcı/CDN önbelleği yenilenir. */
    function media(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (preg_match('#^https?://#', $path)) {
            return $path;
        }
        $mtime = @filemtime(public_path($path));

        return asset($path).($mtime ? '?v='.$mtime : '');
    }
}
