<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ValidateSessionUser
{
    /**
     * Handle an incoming request.
     * 
     * This middleware checks if the authenticated user still exists in the database.
     * If the user was deleted but the session still exists, it logs them out.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // If user is null (deleted from database), logout
            if (!$user || !$user->exists) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return redirect()->route('login')
                    ->with('error', __('auth.session_expired'));
            }
        }

        return $next($request);
    }
}
