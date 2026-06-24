<?php

namespace App\Http\Controllers\Module2;

use App\Http\Controllers\Controller;
use App\Models\Module1\Vendor;
use App\Models\Module2\SupportingDocument;
use App\Models\Shared\AuditLog;
use App\Models\Shared\SupplierNotification;
use Illuminate\Http\Request;

class SupportingDocumentController extends Controller
{
    private function getVendor(): ?Vendor
    {
        return Vendor::where('email', session('email'))->first();
    }

    public function index()
    {
        $vendor = $this->getVendor();

        $docs = $vendor
            ? SupportingDocument::where('supplier_id', $vendor->supplier_id)
                ->orderByDesc('created_at')
                ->get()
            : collect();

        $counts = [
            'all'          => $docs->count(),
            'submitted'    => $docs->where('status', 'submitted')->count(),
            'under_review' => $docs->where('status', 'under_review')->count(),
            'approved'     => $docs->where('status', 'approved')->count(),
            'rejected'     => $docs->where('status', 'rejected')->count(),
        ];

        return view('module2.vendor.supporting-documents.index', compact('vendor', 'docs', 'counts'));
    }

    public function create()
    {
        $vendor = $this->getVendor();
        return view('module2.vendor.supporting-documents.create', compact('vendor'));
    }

    public function store(Request $request)
    {
        $vendor = $this->getVendor();

        if (!$vendor || !$vendor->isActive()) {
            return redirect()->route('vendor.restricted')
                ->with('restriction_reason', 'Only active suppliers may submit PO documents.');
        }

        $validated = $request->validate([
            'title'    => 'nullable|string|max:200',
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'notes'    => 'nullable|string|max:1000',
        ], [
            'document.required' => 'Please upload your PO document file.',
            'document.mimes'    => 'The PO document must be a PDF, JPG, or PNG file.',
            'document.max'      => 'The document must not exceed 10 MB.',
            'notes.max'         => 'Notes must not exceed 1,000 characters.',
        ]);

        $filePath = $request->file('document')->store('supporting_documents', 'public');

        $doc = SupportingDocument::create([
            'supplier_id' => $vendor->supplier_id,
            'user_id'     => session('user_id'),
            'title'       => $validated['title'] ?? null,
            'file_path'   => $filePath,
            'notes'       => $validated['notes'] ?? null,
            'status'      => 'submitted',
        ]);

        $docLabel = $doc->title ? "({$doc->title})" : "DOC-{$doc->id}";

        try {
            SupplierNotification::create([
                'user_id'    => session('user_id'),
                'message'    => "Your PO submission {$docLabel} has been submitted for KTMB review.",
                'type'       => 'success',
                'do_number'  => "DOC-{$doc->id}",
                'link'       => route('vendor.po.index'),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('SupplierNotification write failed: ' . $e->getMessage());
        }

        try {
            AuditLog::createLog(
                action:         'SUPPORTING_DOC_UPLOADED',
                affectedRecord: "Supplier {$vendor->supplier_name} uploaded supporting document {$docLabel}",
                vendorId:       $vendor->supplier_id,
                officerId:      session('user_id'),
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('AuditLog write failed: ' . $e->getMessage());
        }

        return redirect()->route('vendor.po.index')
            ->with('success', 'Your PO has been submitted for KTMB review. You will be notified once it has been reviewed.');
    }
}
