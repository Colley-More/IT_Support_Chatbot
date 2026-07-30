<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
public function handle(Request $request, Closure $next, string ...$roles): Response
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user();

    if (!$user->is_active) {
        Auth::logout();
        return redirect()->route('login')->withErrors(['Your account has been deactivated. Please contact Administrator.']);
    }

    $allowedRoles = collect($roles)
        ->flatMap(fn ($role) => str_contains($role, ',') ? explode(',', $role) : [$role])
        ->map(fn ($role) => trim($role))
        ->filter()
        ->values()
        ->all();

    if (!in_array($user->role, $allowedRoles, true)) {
        return redirect()->route('login')->withErrors(['You do not have permission to access this page.']);
    }

    return $next($request);
}
}
