<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthChecker
{
    public function handle(Request $request, Closure $next, ?string $permission = null)
    {
        if (!Auth::check()) {
            return redirect()->route('login-form')->with('error', 'Please login first!');
        }

        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        // If user is not authenticated or role is missing, deny access
        if (!$user || !$user->role) {
            Auth::logout(); // Ensure they are logged out if session is corrupted
            return redirect()->route('login-form')->with('error', 'Authentication error. Please login again.');
        }

        // Admin bypass: Admins can access all pages
        if (strtolower($user->role->role_name) === 'admin') {
            return $next($request);
        }

        // If a permission is required, check if the user has it
        if ($permission && !$user->hasPermission($permission)) {
            abort(403); // Show 403 Forbidden page
        }

        return $next($request);
    }
}
