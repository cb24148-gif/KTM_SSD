<?php

namespace App\Shared\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        if (session('role') !== 'admin') {
            $fallback = match (session('role')) {
                'reviewer'   => 'reviewer.dashboard',
                'finance'    => 'finance.dashboard',
                'management' => 'management.dashboard',
                default      => 'vendor.dashboard',
            };
            return redirect()->route($fallback)
                ->with('error', 'Admin access only.');
        }

        return $next($request);
    }
}
