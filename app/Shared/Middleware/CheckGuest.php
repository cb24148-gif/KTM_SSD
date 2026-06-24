<?php

namespace App\Shared\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckGuest
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('user_id')) {
            $role = session('role');
            $dest = match ($role) {
                'admin'      => 'admin.dashboard',
                'reviewer'   => 'reviewer.dashboard',
                'finance'    => 'finance.dashboard',
                'management' => 'management.dashboard',
                default      => 'vendor.dashboard',
            };
            return redirect()->route($dest);
        }

        return $next($request);
    }
}
