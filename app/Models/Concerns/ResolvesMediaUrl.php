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
}
