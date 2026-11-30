<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class Uploads
{
    /** Doğrulanmış görseli public/uploads altına rastgele adla kaydeder (symlink gerektirmez). */
    public static function store(UploadedFile $file, string $dir): string
    {
        $ext = strtolower($file->guessExtension() ?: 'jpg');
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            abort(422, 'Geçersiz dosya türü.');
        }
        $dir = 'uploads/'.trim($dir, '/');
        File::ensureDirectoryExists(public_path($dir));
        $name = date('Ymd').'-'.Str::random(16).'.'.$ext;
        $file->move(public_path($dir), $name);

        return $dir.'/'.$name;
    }

    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && ! str_contains($path, '..')) {
            File::delete(public_path($path));
        }
    }

    public const RULE = ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=4000,max_height=4000'];
}
