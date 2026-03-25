<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $request->expectsJson()
                ? response()->json([
                    'status' => false,
                    'message' => __('auth.login_required'),
                ], 401)
                : redirect()->route('login');
        }

        if (! $user->isActive()) {
            if ($request->expectsJson() && $user->currentAccessToken()) {
                $user->currentAccessToken()->delete();
            }

            if (Auth::check()) {
                Auth::logout();
                $request->session()?->invalidate();
                $request->session()?->regenerateToken();
            }

            return $request->expectsJson()
                ? response()->json([
                    'status' => false,
                    'message' => __('auth.account_deactivated'),
                ], 403)
                : redirect()->route('login')->withErrors(['email' => __('auth.account_deactivated')]);
        }

        if (! $user->isAdmin()) {
            return $request->expectsJson()
                ? response()->json([
                    'status' => false,
                    'message' => __('auth.admin_role_required'),
                ], 403)
                : abort(403);
        }

        if ($user instanceof MustVerifyEmail && ! $user->hasVerifiedEmail()) {
            return $request->expectsJson()
                ? response()->json([
                    'status' => false,
                    'message' => __('auth.admin_email_verification_required'),
                ], 403)
                : redirect()->route('verification.notice');
        }

        return $next($request);
    }
}
