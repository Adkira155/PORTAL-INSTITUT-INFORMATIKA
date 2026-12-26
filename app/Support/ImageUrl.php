<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUrl
{
    public static function for(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith(ltrim($path, '/'), 'images/')) {
            return asset(ltrim($path, '/'));
        }

        return Storage::disk(config('filesystems.default'))->url($path);
    }
}
