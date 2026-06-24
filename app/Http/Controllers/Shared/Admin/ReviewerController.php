<?php

namespace App\Http\Controllers\Shared\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module1\Customer;
use App\Models\Module2\DeliveryOrder;
use App\Models\Shared\AuditLog;
use App\Models\Shared\SupplierNotification;
use Illuminate\Http\Request;

class ReviewerController extends Controller
{
    public function doIndex()
    {
        $dos = DeliveryOrder::with('supplier')
            ->whereIn('status', ['submitted', 'under_review', 'approved', 'rejected'])
            ->orderByDesc('created_at')
            ->get();

        $counts = [
            'all'          => $dos->count(),
            'submitted'    => $dos->where('status', 'submitted')->count(),
            'under_review' => $dos->where('status', 'under_review')->count(),
            'approved'     => $dos->where('status', 'approved')->count(),
            'rejected'     => $dos->where('status', 'rejected')->count(),
        ];

        return view('shared.admin.reviewer.do-index', compact('dos', 'counts'));
    }

    public function doShow(int $id)
    {
        $do = DeliveryOrder::with('supplier')->findOrFail($id);
        return view('shared.admin.reviewer.do-show', compact('do'));
    }

    public function doReview(Request $request, int $id)
    {
        $do = DeliveryOrder::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:under_review,approved,rejected',
            'reason' => 'nullable|string|max:1000',
        ], [
            'status.required' => 'Please select a review status.',
            'status.in'       => 'Invalid status value.',
        ]);

        if ($validated['status'] === 'rejected' && empty(trim($validated['reason'] ?? ''))) {
            return back()
                ->withErrors(['reason' => 'A rejection reason is required when rejecting a Delivery Order.'])
                ->withInput();
        }

        $oldStatus = $do->status;
        $do->status = $validated['status'];
        $do->reason = ($validated['status'] === 'rejected') ? trim($validated['reason']) : null;
        $do->save();

        // ── Supplier notification ─────────────────────────────────────
        $notifMessages = [
            'under_review' => "Your Delivery Order {$do->do_number} is now under review by KTMB.",
            'approved'     => "Your Delivery Order {$do->do_number} has been approved. You may now create an invoice.",
            'rejected'     => "Your Delivery Order {$do->do_number} has been rejected. Please check the reason provided.",
        ];

        try {
            SupplierNotification::create([
                'user_id'     => $do->user_id,
                'supplier_id' => $do->supplier_id,
                'type'        => $validated['status'] === 'rejected' ? 'error' : 'success',
                'status'      => 'unread',
                'content'     => $notifMessages[$validated['status']],
                'created_at'  => now(),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('SupplierNotification write failed: ' . $e->getMessage());
        }

        // ── Audit log ─────────────────────────────────────────────────
        try {
            AuditLog::createLog(
                action:         'DO_STATUS_CHANGED',
                affectedRecord: "DO {$do->do_number}: {$oldStatus} → {$validated['status']} by " . session('username'),
                vendorId:       $do->supplier_id,
                doId:           $do->do_id,
                officerId:      session('user_id'),
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('AuditLog write failed: ' . $e->getMessage());
        }

        $label = match ($validated['status']) {
            'under_review' => 'marked as Under Review',
            'approved'     => 'approved',
            'rejected'     => 'rejected',
            default        => 'updated',
        };

        return back()->with('success', "Delivery Order {$do->do_number} has been {$label}.");
    }

    public function assignReviewer(Request $request, int $id)
    {
        $validated = $request->validate([
            'reviewer_id' => 'required|integer|exists:customers,user_id',
        ]);

        $do = DeliveryOrder::with('supplier')->findOrFail($id);

        $reviewer = Customer::where('user_id', $validated['reviewer_id'])
            ->where('role', 'reviewer')
            ->where('status', 'active')
            ->firstOrFail();

        $do->staff_id = $reviewer->username;
        $do->save();

        // Notify the assigned reviewer
        try {
            SupplierNotification::create([
                'user_id'     => $reviewer->user_id,
                'supplier_id' => $do->supplier_id,
                'type'        => 'info',
                'status'      => 'unread',
                'content'     => "DO Assigned for Review: You have been assigned to review Delivery Order {$do->do_number}"
                               . ($do->supplier ? " from {$do->supplier->supplier_name}" : '') . '.',
                'created_at'  => now(),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Reviewer notification failed: ' . $e->getMessage());
        }

        // Notify the vendor
        try {
            SupplierNotification::create([
                'user_id'     => $do->user_id,
                'supplier_id' => $do->supplier_id,
                'type'        => 'info',
                'status'      => 'unread',
                'content'     => "Your Delivery Order {$do->do_number} has been assigned to a KTM reviewer and is being processed.",
                'created_at'  => now(),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Vendor notification failed: ' . $e->getMessage());
        }

        // Audit log
        try {
            AuditLog::createLog(
                action:         'DO_REVIEWER_ASSIGNED',
                affectedRecord: "DO {$do->do_number} assigned to reviewer {$reviewer->username} by " . session('username'),
                vendorId:       $do->supplier_id,
                doId:           $do->do_id,
                officerId:      session('user_id'),
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('AuditLog write failed: ' . $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success'  => true,
                'message'  => "DO {$do->do_number} assigned to {$reviewer->username}.",
                'reviewer' => $reviewer->username,
                'do_id'    => $do->do_id,
            ]);
        }

        return back()->with('success', "DO {$do->do_number} assigned to reviewer {$reviewer->username}.");
    }
}
