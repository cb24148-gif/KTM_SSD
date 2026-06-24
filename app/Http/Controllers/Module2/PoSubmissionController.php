<?php

namespace App\Http\Controllers\Module2;

use App\Http\Controllers\Controller;
use App\Models\Module1\Customer;
use App\Models\Module1\Vendor;
use App\Models\Module2\PoSubmission;
use App\Models\Shared\AuditLog;
use App\Models\Shared\SupplierNotification;
use Illuminate\Http\Request;

class PoSubmissionController extends Controller
{
    private function getVendor(): ?Vendor
    {
        return Vendor::where('email', session('email'))->first();
    }

    public function index()
    {
        $vendor = $this->getVendor();

        $submissions = $vendor
            ? PoSubmission::where('supplier_id', $vendor->supplier_id)
                ->orderByDesc('created_at')
                ->get()
            : collect();

        $counts = [
            'all'          => $submissions->count(),
            'submitted'    => $submissions->where('status', 'submitted')->count(),
            'under_review' => $submissions->where('status', 'under_review')->count(),
            'approved'     => $submissions->where('status', 'approved')->count(),
            'rejected'     => $submissions->where('status', 'rejected')->count(),
        ];

        return view('module2.vendor.po-submissions.index', compact('vendor', 'submissions', 'counts'));
    }

    public function create()
    {
        $vendor = $this->getVendor();
        return view('module2.vendor.po-submissions.create', compact('vendor'));
    }

    public function store(Request $request)
    {
        $vendor = $this->getVendor();

        if (!$vendor || !$vendor->isActive()) {
            return redirect()->route('vendor.restricted')
                ->with('restriction_reason', 'Only active suppliers may submit PO documents.');
        }

        $validated = $request->validate([
            'po_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'notes'       => 'nullable|string|max:1000',
        ], [
            'po_document.required' => 'Please upload your PO document.',
            'po_document.mimes'    => 'The PO document must be a PDF, JPG, JPEG, or PNG file.',
            'po_document.max'      => 'The PO document must not exceed 10 MB.',
            'notes.max'            => 'Notes must not exceed 1,000 characters.',
        ]);

        $filePath = $request->file('po_document')->store('po_submissions', 'public');

        $submission = PoSubmission::create([
            'supplier_id' => $vendor->supplier_id,
            'user_id'     => session('user_id'),
            'file_path'   => $filePath,
            'notes'       => $validated['notes'] ?? null,
            'status'      => 'submitted',
        ]);

        try {
            SupplierNotification::create([
                'user_id'    => session('user_id'),
                'message'    => 'Your PO document has been submitted for review.',
                'type'       => 'info',
                'do_number'  => 'PO-' . $submission->id,
                'link'       => route('vendor.po.index'),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Notification failed: ' . $e->getMessage());
        }

        try {
            AuditLog::createLog(
                action:         'PO_SUBMITTED',
                affectedRecord: "Supplier {$vendor->supplier_name} submitted PO document (ID: {$submission->id})",
                vendorId:       $vendor->supplier_id,
                officerId:      session('user_id'),
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('AuditLog failed: ' . $e->getMessage());
        }

        // Notify all reviewer / ktm_officer users
        try {
            $reviewers = Customer::where('role', 'reviewer')->where('status', 'active')->get();
            foreach ($reviewers as $rev) {
                SupplierNotification::create([
                    'user_id'    => $rev->user_id,
                    'message'    => "New PO submission from {$vendor->supplier_name} requires review (ID: {$submission->id}).",
                    'type'       => 'info',
                    'do_number'  => 'PO-' . $submission->id,
                    'link'       => route('reviewer.po.show', $submission->id),
                    'created_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Reviewer PO notification failed: ' . $e->getMessage());
        }

        return redirect()->route('vendor.po.index')
            ->with('success', 'Your PO document has been submitted for KTMB review. You will be notified once reviewed.');
    }
}
