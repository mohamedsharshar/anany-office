<?php

namespace App\Support;

class SiteBranding
{
    public static function shortName(): string
    {
        return self::translation('nav.app_name', config('app.name', 'Laravel'));
    }

    public static function siteName(): string
    {
        return self::translation('app.name', self::shortName());
    }

    public static function pageTitle(?string $pageTitle = null, bool $formal = false): string
    {
        $brandName = $formal ? self::siteName() : self::shortName();
        $title = trim((string) $pageTitle);

        if ($title === '') {
            return $brandName;
        }

        foreach (array_unique(array_filter([$brandName, self::shortName(), self::siteName()])) as $candidate) {
            if (mb_stripos($title, $candidate) !== false) {
                return $title;
            }
        }

        return "{$title} - {$brandName}";
    }

    public static function logoUrl(): string
    {
        return asset('logo.png');
    }

    public static function faviconUrl(): string
    {
        return self::logoUrl();
    }

    private static function translation(string $key, string $fallback): string
    {
        $value = trim((string) __($key));

        return $value !== '' && $value !== $key ? $value : $fallback;
    }
}
