<?php

namespace App\Support;

class SiteBranding
{
    /**
     * Build an absolute public asset URL that matches the current request host.
     * This avoids issues when APP_URL differs from the URL you browse.
     */
    public static function assetUrl(string $path): string
    {
        $path = ltrim($path, '/');

        try {
            $request = request();
            if ($request) {
                $schemeAndHost = $request->getSchemeAndHttpHost(); // e.g. http://localhost:8000
                $basePath = $request->getBaseUrl(); // e.g. /anany-office (or empty)

                $basePath = $basePath ? rtrim($basePath, '/') : '';
                return "{$schemeAndHost}{$basePath}/{$path}";
            }
        } catch (\Throwable $e) {
            // Fall back to Laravel's asset() helper.
        }

        return asset($path);
    }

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

    public static function browserTitle(?string $pageTitle = null, bool $formal = false): string
    {
        return self::isolateTitleSegments(self::pageTitle($pageTitle, $formal));
    }

    public static function logoUrl(): string
    {
        return self::assetUrl('logo.png');
    }

    public static function faviconUrl(): string
    {
        // Use an inline SVG data URI as favicon so it always shows correctly
        $svg = '<svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">'
             . '<rect x="5" y="4" width="20" height="26" rx="2" fill="#1e3a5f"/>'
             . '<rect x="8" y="8" width="14" height="2.5" rx="1" fill="white" opacity="0.9"/>'
             . '<rect x="8" y="13" width="10" height="2" rx="1" fill="white" opacity="0.55"/>'
             . '<rect x="8" y="17" width="12" height="2" rx="1" fill="white" opacity="0.55"/>'
             . '<rect x="8" y="21" width="8" height="2" rx="1" fill="white" opacity="0.55"/>'
             . '<circle cx="30" cy="29" r="8" fill="#2563eb"/>'
             . '<path d="M26.5 29l2.5 2.5 4.5-4.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
             . '</svg>';
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    private static function translation(string $key, string $fallback): string
    {
        $value = trim((string) __($key));

        return $value !== '' && $value !== $key ? $value : $fallback;
    }

    private static function isolateTitleSegments(string $title): string
    {
        $title = trim($title);

        if ($title === '') {
            return $title;
        }

        foreach ([' | ', ' - ', ' – ', ' — '] as $separator) {
            if (! str_contains($title, $separator)) {
                continue;
            }

            $segments = array_map('trim', explode($separator, $title));

            return implode($separator, array_map(
                static fn (string $segment): string => self::isolateText($segment),
                $segments
            ));
        }

        return self::isolateText($title);
    }

    private static function isolateText(string $value): string
    {
        $value = trim($value);

        return $value === '' ? $value : "\u{2068}{$value}\u{2069}";
    }
}
