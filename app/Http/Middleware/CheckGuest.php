<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckGuest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is already authenticated
        if (session()->has('user_id')) {
            // Redirect based on role
            $role = session('role');
            
            if (in_array($role, ['admin', 'manager'])) {
                return redirect()->route('dashboard');
            }
            
            return redirect()->route('vendor.dashboard');
        }

        return $next($request);
    }
}
