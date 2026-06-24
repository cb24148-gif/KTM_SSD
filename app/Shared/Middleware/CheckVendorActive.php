<?php

namespace App\Shared\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Module1\Customer;
use App\Models\Module1\Vendor;
use App\Services\Module1\VendorRegistryService;

/**
 * Enforces section 1.1: only active and verified vendors may submit documents.
 * Read-only routes (profile, status, dashboard) are always allowed through.
 * Write routes (DO submission, invoice submission) require isActive() on the supplier record.
 */
class CheckVendorActive
{
    // Routes that deactivated vendors may still access (read-only)
    private const READ_ONLY_ROUTES = [
        'vendor.dashboard',
        'vendor.profile',
        'vendor.status',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login');
        }

        $user = Customer::find(session('user_id'));

        if (!$user) {
            session()->flush();
            return redirect()->route('login')->with('error', 'Session expired. Please log in again.');
        }

        // Customer account must be active
        if (!$user->isActive()) {
            session()->flush();
            return redirect()->route('login')->with('error', 'Your account has been deactivated. Please contact support.');
        }

        // Resolve the supplier record from the master registry
        $vendor = Vendor::where('email', $user->email)->first();

        // Log this status check
        try {
            (new VendorRegistryService())->logLoginCheck(
                $user->email,
                $vendor,
                $user->user_id,
                $request->ip()
            );
        } catch (\Throwable) {
            // Never let logging crash the request
        }

        // If supplier is deactivated and the route requires write access → block
        $currentRoute = $request->route()?->getName();
        $isReadOnly   = in_array($currentRoute, self::READ_ONLY_ROUTES, true);

        if ($vendor && !$vendor->isActive() && !$isReadOnly) {
            return redirect()->route('vendor.restricted')
                ->with('restriction_reason', 'Your supplier account (' . $vendor->vendor_number . ') has been deactivated in the KTM master system. Document submission is suspended.');
        }

        // Share vendor state with all views in this request
        view()->share('_vendorActive', $vendor?->isActive() ?? false);
        view()->share('_vendor', $vendor);

        return $next($request);
    }
}
