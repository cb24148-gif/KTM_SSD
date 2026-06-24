<?php

namespace App\Shared\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        $userRole = session('role');

        // Admin bypasses all role checks
        if ($userRole === 'admin') {
            return $next($request);
        }

        if (!in_array($userRole, $roles)) {
            $fallback = match ($userRole) {
                'reviewer'   => 'reviewer.dashboard',
                'finance'    => 'finance.dashboard',
                'management' => 'management.dashboard',
                default      => 'vendor.dashboard',
            };
            return redirect()->route($fallback)
                ->with('error', 'You do not have permission to access that page.');
        }

        return $next($request);
    }
}
