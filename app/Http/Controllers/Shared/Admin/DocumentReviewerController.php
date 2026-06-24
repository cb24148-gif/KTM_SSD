<?php

namespace App\Http\Controllers\Shared\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module2\PoSubmission;
use App\Models\Shared\AuditLog;
use App\Models\Shared\SupplierNotification;
use Illuminate\Http\Request;

class DocumentReviewerController extends Controller
{
    public function index()
    {
        $submissions = PoSubmission::with('supplier')
            ->orderByDesc('created_at')
            ->get();

        $counts = [
            'all'          => $submissions->count(),
            'submitted'    => $submissions->where('status', 'submitted')->count(),
            'under_review' => $submissions->where('status', 'under_review')->count(),
            'approved'     => $submissions->where('status', 'approved')->count(),
            'rejected'     => $submissions->where('status', 'rejected')->count(),
        ];

        return view('shared.admin.reviewer.doc-index', compact('submissions', 'counts'));
    }

    public function show(int $id)
    {
        $submission = PoSubmission::with(['supplier', 'deliveryOrders'])->findOrFail($id);
        return view('shared.admin.reviewer.doc-show', compact('submission'));
    }

    public function review(Request $request, int $id)
    {
        $submission = PoSubmission::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:under_review,approved,rejected',
            'reason' => 'nullable|string|max:1000',
        ], [
            'status.required' => 'Please select a review decision.',
        ]);

        if ($validated['status'] === 'rejected' && empty(trim($validated['reason'] ?? ''))) {
            return back()
                ->withErrors(['reason' => 'A rejection reason is required when rejecting.'])
                ->withInput();
        }

        $oldStatus = $submission->status;
        $submission->status      = $validated['status'];
        $submission->reason      = $validated['status'] === 'rejected' ? trim($validated['reason']) : null;
        $submission->reviewed_by = session('username');
        $submission->reviewed_at = now();

        if ($validated['status'] === 'approved' && !$submission->po_number) {
            $submission->po_number = PoSubmission::generatePoNumber();
        }

        $submission->save();

        $poNum = $submission->po_number ?? "PO-{$submission->id}";

        $messages = [
            'under_review' => 'Your PO submission is now under review.',
            'approved'     => "Your PO submission has been approved. PO Number {$poNum} has been generated.",
            'rejected'     => 'Your PO submission has been rejected. Please check the reason.',
        ];

        try {
            SupplierNotification::create([
                'user_id'    => $submission->user_id,
                'message'    => $messages[$validated['status']],
                'type'       => $validated['status'] === 'rejected' ? 'error' : 'success',
                'do_number'  => $poNum,
                'link'       => route('vendor.po.index'),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Notification failed: ' . $e->getMessage());
        }

        try {
            AuditLog::createLog(
                action:         'PO_REVIEWED',
                affectedRecord: "PO {$poNum}: {$oldStatus} → {$validated['status']} by " . session('username'),
                vendorId:       $submission->supplier_id,
                officerId:      session('user_id'),
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('AuditLog failed: ' . $e->getMessage());
        }

        $label = match ($validated['status']) {
            'under_review' => 'marked as Under Review',
            'approved'     => "approved — PO Number {$poNum} generated",
            'rejected'     => 'rejected',
            default        => 'updated',
        };

        return back()->with('success', "PO submission has been {$label}.");
    }
}
