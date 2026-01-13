<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (auth('web')->check() && auth('web')->user()->role === 'admin') {
            // Log::info("Auth user role (web): " . auth('web')->user()->role);
            return $next($request);
        }
        $error = 'Credentials did not match.';
        if (auth('web')->check()) {
            // Perform full logout
            Auth::logout();

            // Invalidate the entire session
            $request->session()->invalidate();

            // Regenerate CSRF token for security
            $request->session()->regenerateToken();
        }
        return redirect()->route('login')->with('error', $error);
    }
}
