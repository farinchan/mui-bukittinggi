<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

trait ResolvesMediaUrl
{
    public static function resolveMediaUrl(?string $value, ?string $default = null): ?string
    {
        if (empty($value)) {
            return $default;
        }

        if (preg_match('#^https?://#i', $value) === 1) {
            return $value;
        }

        return Storage::url($value);
    }

    public static function resolveAbsoluteMediaUrl(?string $value, ?string $default = null): ?string
    {
        $url = static::resolveMediaUrl($value, $default);
        if (empty($url)) {
            return null;
        }

        if (preg_match('#^https?://#i', $url) === 1) {
            return $url;
        }

        return url($url);
    }
}
