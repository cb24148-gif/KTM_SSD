<?php

namespace App\Http\Controllers\Module2;

use App\Http\Controllers\Controller;
use App\Models\Module1\Customer;
use App\Models\Module1\Vendor;
use App\Models\Module2\DeliveryOrder;
use App\Models\Module2\PurchaseOrder;
use App\Models\Shared\AuditLog;
use App\Models\Shared\SupplierNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DeliveryOrderController extends Controller
{
    private function getVendor(): ?Vendor
    {
        return Vendor::where('email', session('email'))->first();
    }

    private function generateDoNumber(): string
    {
        $year  = now()->year;
        $count = DeliveryOrder::whereYear('created_at', $year)->count() + 1;
        return sprintf('DO-%d-%04d', $year, $count);
    }

    private function writeAuditLog(string $action, string $record, int $supplierId, int $doId): void
    {
        try {
            AuditLog::createLog(
                action:         $action,
                affectedRecord: $record,
                vendorId:       $supplierId,
                doId:           $doId,
                officerId:      session('user_id'),
            );
        } catch (\Throwable $e) {
            Log::error('AuditLog write failed: ' . $e->getMessage());
        }
    }

    private function notifyReviewers(DeliveryOrder $do, Vendor $vendor): void
    {
        try {
            $reviewers = Customer::where('role', 'reviewer')->where('status', 'active')->get();
            foreach ($reviewers as $rev) {
                SupplierNotification::create([
                    'user_id'     => $rev->user_id,
                    'supplier_id' => $vendor->supplier_id,
                    'type'        => 'info',
                    'status'      => 'unread',
                    'content'     => "New DO Requires Review: DO {$do->do_number} submitted by {$vendor->supplier_name} and requires your review.",
                    'created_at'  => now(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Reviewer DO notification failed: ' . $e->getMessage());
        }
    }

    // ── Index ─────────────────────────────────────────────────────────

    public function index()
    {
        $vendor = $this->getVendor();

        $dos = $vendor
            ? DeliveryOrder::where('supplier_id', $vendor->supplier_id)
                ->orderByDesc('created_at')
                ->get()
            : collect();

        $counts = [
            'all'          => $dos->count(),
            'submitted'    => $dos->where('status', 'submitted')->count(),
            'under_review' => $dos->where('status', 'under_review')->count(),
            'approved'     => $dos->where('status', 'approved')->count(),
            'rejected'     => $dos->where('status', 'rejected')->count(),
        ];

        return view('module2.vendor.index', compact('vendor', 'dos', 'counts'));
    }

    // ── Create form ───────────────────────────────────────────────────

    public function create()
    {
        $vendor      = $this->getVendor();
        $suggested   = $this->generateDoNumber();

        $approvedPos = $vendor
            ? PurchaseOrder::approved()
                ->forSupplier($vendor->supplier_id)
                ->orderBy('po_number')
                ->get()
            : collect();

        return view('module2.vendor.create', compact('vendor', 'suggested', 'approvedPos'));
    }

    // ── Store (submit or save as draft) ──────────────────────────────

    public function store(Request $request)
    {
        $vendor = $this->getVendor();

        if (!$vendor || !$vendor->isActive()) {
            return redirect()->route('vendor.restricted')
                ->with('restriction_reason', 'Only active suppliers may create Delivery Orders.');
        }

        $validated = $request->validate([
            'do_number'              => 'required|string|max:255|unique:delivery_orders,do_number',
            'po_number'              => 'required|string|max:255',
            'do_document'            => 'required_unless:action,draft|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'proof_of_delivery'      => 'required_unless:action,draft|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'delivery_date'          => 'nullable|date',
            'remarks'                => 'nullable|string|max:2000',
        ], [
            'do_number.required'              => 'DO Number is required.',
            'do_number.unique'                => 'This DO Number already exists.',
            'po_number.required'              => 'PO Number is required.',
            'do_document.required_unless'     => 'Delivery Order Document is required before submitting the Delivery Order.',
            'do_document.file'                => 'Delivery Order Document must be a valid file.',
            'do_document.mimes'               => 'Delivery Order Document must be a PDF, JPG, JPEG, or PNG file.',
            'do_document.max'                 => 'Delivery Order Document must not exceed 10 MB.',
            'proof_of_delivery.required_unless' => 'Proof of Delivery is required before submitting the Delivery Order.',
            'proof_of_delivery.file'          => 'Proof of Delivery must be a valid file.',
            'proof_of_delivery.mimes'         => 'Proof of Delivery must be a PDF, JPG, JPEG, or PNG file.',
            'proof_of_delivery.max'           => 'Proof of Delivery must not exceed 10 MB.',
        ]);

        $doLinkPath = $request->hasFile('do_document')
            ? $request->file('do_document')->store('delivery_orders/do_documents', 'public')
            : null;

        $proofLink = $request->hasFile('proof_of_delivery')
            ? $request->file('proof_of_delivery')->store('delivery_orders/proof', 'public')
            : null;

        // Use proof path as do_link fallback when no separate DO document uploaded
        if (!$doLinkPath && $proofLink) {
            $doLinkPath = $proofLink;
        }

        $isDraft = $request->input('action') === 'draft';
        $status  = $isDraft ? 'draft' : 'submitted';

        $do = DeliveryOrder::create([
            'do_number'    => $validated['do_number'],
            'po_number'    => $validated['po_number'],
            'staff_id'     => 'PENDING',
            'do_link'      => $doLinkPath,
            'proof_link'   => $proofLink,
            'status'       => $status,
            'created_by'   => session('username'),
            'created_date' => now(),
            'user_id'      => session('user_id'),
            'supplier_id'  => $vendor->supplier_id,
        ]);

        if ($isDraft) {
            return redirect()->route('vendor.do.show', $do->do_id)
                ->with('success', "Delivery Order {$do->do_number} saved as draft. You can submit it later.");
        }

        $this->writeAuditLog(
            'DO_SUBMITTED',
            "Vendor submitted Delivery Order {$do->do_number}" . ($do->po_number ? " for PO {$do->po_number}" : '') . '.',
            $vendor->supplier_id,
            $do->do_id
        );

        SupplierNotification::create([
            'user_id'     => session('user_id'),
            'supplier_id' => $vendor->supplier_id,
            'type'        => 'success',
            'status'      => 'unread',
            'content'     => "DO Submitted Successfully: Delivery Order {$do->do_number} has been submitted for KTMB review.",
            'created_at'  => now(),
        ]);

        $this->notifyReviewers($do, $vendor);

        return redirect()->route('vendor.do.index')
            ->with('success', "Delivery Order {$do->do_number} submitted successfully. KTMB will review your documents.");
    }

    // ── Show ──────────────────────────────────────────────────────────

    public function show(int $id)
    {
        $vendor = $this->getVendor();

        $do = DeliveryOrder::where('do_id', $id)
            ->where('supplier_id', $vendor?->supplier_id)
            ->firstOrFail();

        return view('module2.vendor.show', compact('vendor', 'do'));
    }

    // ── Submit form (re-upload docs on rejection) ─────────────────────

    public function submitForm(int $id)
    {
        $vendor = $this->getVendor();

        $do = DeliveryOrder::where('do_id', $id)
            ->where('supplier_id', $vendor?->supplier_id)
            ->firstOrFail();

        if ($do->status !== 'rejected') {
            return redirect()->route('vendor.do.show', $do->do_id)
                ->with('error', 'Only rejected Delivery Orders can be resubmitted.');
        }

        return view('module2.vendor.submit', compact('vendor', 'do'));
    }

    public function submitStore(Request $request, int $id)
    {
        $vendor = $this->getVendor();

        if (!$vendor || !$vendor->isActive()) {
            return redirect()->route('vendor.restricted')
                ->with('restriction_reason', 'Only active suppliers may resubmit Delivery Orders.');
        }

        $do = DeliveryOrder::where('do_id', $id)
            ->where('supplier_id', $vendor->supplier_id)
            ->firstOrFail();

        if ($do->status !== 'rejected') {
            return redirect()->route('vendor.do.show', $do->do_id)
                ->with('error', 'Only rejected Delivery Orders can be resubmitted.');
        }

        $request->validate([
            'do_document'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'proof_of_delivery' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        if (!$request->hasFile('do_document') && !$do->do_link) {
            return back()->withErrors(['do_document' => 'Please upload the signed Delivery Order document.']);
        }
        if (!$request->hasFile('proof_of_delivery') && !$do->proof_link) {
            return back()->withErrors(['proof_of_delivery' => 'Please upload the Proof of Delivery.']);
        }

        $doLinkPath    = $do->do_link;
        $proofLinkPath = $do->proof_link;

        if ($request->hasFile('do_document')) {
            $doLinkPath = $request->file('do_document')->store('delivery_orders/do_documents', 'public');
        }
        if ($request->hasFile('proof_of_delivery')) {
            $proofLinkPath = $request->file('proof_of_delivery')->store('delivery_orders/proof', 'public');
        }

        $do->update([
            'do_link'    => $doLinkPath,
            'proof_link' => $proofLinkPath,
            'status'     => 'submitted',
            'reason'     => null,
        ]);

        $this->writeAuditLog(
            'DO_SUBMITTED',
            "Vendor resubmitted Delivery Order {$do->do_number} after rejection.",
            $vendor->supplier_id,
            $do->do_id
        );

        SupplierNotification::create([
            'user_id'     => session('user_id'),
            'supplier_id' => $vendor->supplier_id,
            'type'        => 'success',
            'status'      => 'unread',
            'content'     => "DO Resubmitted: Delivery Order {$do->do_number} has been resubmitted for review.",
            'created_at'  => now(),
        ]);

        $this->notifyReviewers($do, $vendor);

        return redirect()->route('vendor.do.show', $do->do_id)
            ->with('success', "Delivery Order {$do->do_number} resubmitted successfully.");
    }

    // ── Proof of Delivery — secure file access ────────────────────────

    public function proof(int $id)
    {
        $role = session('role');

        if (!in_array($role, ['vendor', 'reviewer', 'finance', 'admin', 'management'])) {
            abort(403);
        }

        $do = DeliveryOrder::findOrFail($id);

        if ($role === 'vendor') {
            $vendor = $this->getVendor();
            if (!$vendor || $do->supplier_id !== $vendor->supplier_id) {
                abort(403);
            }
        }

        if (!$do->proof_link) {
            abort(404, 'No Proof of Delivery attached.');
        }

        $path = Storage::disk('public')->path($do->proof_link);
        if (!file_exists($path)) {
            abort(404, 'Proof of Delivery file not found.');
        }

        return response()->file($path, [
            'Content-Disposition' => 'inline; filename="proof-' . $do->do_number . '"',
        ]);
    }

    // ── Print View ────────────────────────────────────────────────────

    public function printDo(int $id)
    {
        $vendor = $this->getVendor();

        $do = DeliveryOrder::where('do_id', $id)
            ->where('supplier_id', $vendor?->supplier_id)
            ->firstOrFail();

        return view('module2.vendor.print', compact('vendor', 'do'));
    }
}
