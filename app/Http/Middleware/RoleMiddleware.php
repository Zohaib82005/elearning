<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
 public function handle($request, Closure $next, ...$roles)
{
    // Check if user is logged in
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    // Get logged-in user's role
    $userRole = auth()->user()->role;

    // Check if user's role is in allowed roles
    if (!in_array($userRole, $roles)) {
        abort(403, 'Unauthorized Access');
    }

    return $next($request);
}
}
