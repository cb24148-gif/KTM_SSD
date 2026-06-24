<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Module1\Customer;

class CheckVendorActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!session()->has('user_id')) {
            return redirect()->route('login');
        }

        // Get current user
        $user = Customer::find(session('user_id'));

        if (!$user) {
            session()->flush();
            return redirect()->route('login')->with('error', 'User not found.');
        }

        // Check if user is active
        if (!$user->isActive()) {
            session()->flush();
            return redirect()->route('login')->with('error', 'Your account is inactive. Please contact support.');
        }

        return $next($request);
    }
}
