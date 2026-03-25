<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    private const SUPPORTED_LOCALES = ['ar', 'en'];

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $defaultLocale = config('app.locale', 'ar');
        $sessionLocale = session('locale');
        $isUserSelectedLocale = session('locale_selected', false);

        if (! in_array($sessionLocale, self::SUPPORTED_LOCALES, true)) {
            $sessionLocale = null;
            $isUserSelectedLocale = false;
        }

        $locale = $isUserSelectedLocale && $sessionLocale !== null
            ? $sessionLocale
            : $defaultLocale;

        app()->setLocale($locale);
        session([
            'locale' => $locale,
            'locale_selected' => $isUserSelectedLocale,
        ]);

        return $next($request);
    }
}
