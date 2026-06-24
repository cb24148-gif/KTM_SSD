<?php

namespace App\Http\Controllers\Module4\Reviewer;

use App\Http\Controllers\Controller;
use App\Models\Module2\DeliveryOrder;
use App\Models\Shared\AuditLog;
use App\Models\Shared\SupplierNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ReviewerPortalController extends Controller
{
    // ── Dashboard ─────────────────────────────────────────────────────

    public function dashboard()
    {
        $pendingDos     = DeliveryOrder::where('status', 'submitted')->count();
        $underReviewDos = DeliveryOrder::where('status', 'under_review')->count();

        $recentDos = DeliveryOrder::with('supplier')
            ->whereIn('status', ['approved', 'rejected'])
            ->orderByDesc('updated_at')
            ->limit(8)
            ->get();

        return view('module4.reviewer.dashboard', compact(
            'pendingDos', 'underReviewDos', 'recentDos'
        ));
    }

    // ── DO list ───────────────────────────────────────────────────────

    public function doIndex()
    {
        $dos = DeliveryOrder::with('supplier')
            ->orderByDesc('created_at')
            ->get();

        $counts = [
            'all'          => $dos->count(),
            'submitted'    => $dos->where('status', 'submitted')->count(),
            'under_review' => $dos->where('status', 'under_review')->count(),
            'approved'     => $dos->where('status', 'approved')->count(),
            'rejected'     => $dos->where('status', 'rejected')->count(),
        ];

        return view('module4.reviewer.do-reviews', compact('dos', 'counts'));
    }

    // ── DO detail ─────────────────────────────────────────────────────

    public function doShow(int $id)
    {
        $do = DeliveryOrder::with(['supplier'])->findOrFail($id);
        return view('module4.reviewer.do-show', compact('do'));
    }

    // ── DO review action ──────────────────────────────────────────────

    public function doReview(Request $request, int $id)
    {
        $do = DeliveryOrder::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:under_review,approved,rejected',
            'reason' => 'nullable|string|max:1000',
        ], ['status.required' => 'Please select a review decision.']);

        if ($validated['status'] === 'rejected' && empty(trim($validated['reason'] ?? ''))) {
            return back()->withErrors(['reason' => 'A rejection reason is required when rejecting a DO.'])->withInput();
        }

        $oldStatus  = $do->status;
        $do->status = $validated['status'];
        $do->reason = $validated['status'] === 'rejected' ? trim($validated['reason']) : null;
        $do->save();

        $messages = [
            'under_review' => "Your Delivery Order {$do->do_number} is now under review by KTMB.",
            'approved'     => "Your Delivery Order {$do->do_number} has been approved. You may now create an invoice.",
            'rejected'     => "Your Delivery Order {$do->do_number} has been rejected. Please check the reason provided.",
        ];

        $notifTypes = [
            'under_review' => 'info',
            'approved'     => 'success',
            'rejected'     => 'error',
        ];

        try {
            if ($do->user_id) {
                SupplierNotification::create([
                    'user_id'     => $do->user_id,
                    'supplier_id' => $do->supplier_id,
                    'type'        => $notifTypes[$validated['status']] ?? 'info',
                    'status'      => 'unread',
                    'content'     => $messages[$validated['status']],
                    'created_at'  => now(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Reviewer DO notification failed: ' . $e->getMessage());
        }

        try {
            AuditLog::createLog(
                action:         'DO_STATUS_CHANGED',
                affectedRecord: "DO {$do->do_number}: {$oldStatus} → {$validated['status']} by " . session('username'),
                vendorId:       $do->supplier_id,
                doId:           $do->do_id,
                officerId:      session('user_id'),
            );
        } catch (\Throwable $e) {
            Log::error('Reviewer DO audit log failed: ' . $e->getMessage());
        }

        $label = match ($validated['status']) {
            'under_review' => 'marked as Under Review',
            'approved'     => 'approved',
            'rejected'     => 'rejected',
            default        => 'updated',
        };

        return back()->with('success', "Delivery Order {$do->do_number} has been {$label}.");
    }

    // ── History ───────────────────────────────────────────────────────

    public function history()
    {
        $recentDos = DeliveryOrder::with('supplier')
            ->whereIn('status', ['approved', 'rejected'])
            ->orderByDesc('updated_at')
            ->limit(100)
            ->get();

        return view('module4.reviewer.history', compact('recentDos'));
    }
}
