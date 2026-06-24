<?php

namespace App\Http\Controllers\Shared\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module1\Customer;
use App\Models\Module1\Vendor;
use App\Models\Module2\PurchaseOrder;
use App\Models\Shared\SupplierNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PurchaseOrderController extends Controller
{
    // ── Helpers ───────────────────────────────────────────────────────

    private function generatePoNumber(): string
    {
        $year  = now()->year;
        $count = PurchaseOrder::whereYear('created_at', $year)->count() + 1;
        return sprintf('PO-%d-%04d', $year, $count);
    }

    // ── Index ─────────────────────────────────────────────────────────

    public function index()
    {
        $pos = PurchaseOrder::orderByDesc('created_at')->get();

        $vendorNumbers = $pos->pluck('vendor_number')->filter()->unique()->values()->toArray();
        $vendors = Vendor::whereIn('vendor_number', $vendorNumbers)->get()->keyBy('vendor_number');

        return view('shared.admin.purchase-orders.index', compact('pos', 'vendors'));
    }

    // ── Create / Store ────────────────────────────────────────────────

    public function create()
    {
        $vendors      = Vendor::active()->orderBy('supplier_name')->get(['supplier_id', 'vendor_number', 'supplier_name']);
        $previewPoNum = $this->generatePoNumber();
        return view('shared.admin.purchase-orders.create', compact('vendors', 'previewPoNum'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ktm_project_ref'          => 'required|string|max:200',
            'description'              => 'nullable|string|max:1000',
            'supplier_id'              => 'required|integer',
            'amount'                   => 'nullable|numeric|min:0',
            'issued_date'              => 'required|date',
            'expiry_date'              => 'nullable|date|after_or_equal:issued_date',
            'notes'                    => 'nullable|string|max:2000',
            'items'                    => 'required|array|min:1',
            'items.*.item_no'          => 'required|string|max:50',
            'items.*.description'      => 'required|string|max:500',
            'items.*.quantity'         => 'required|integer|min:1',
        ], [
            'ktm_project_ref.required'         => 'KTM Project Reference is required.',
            'supplier_id.required'             => 'Please select a vendor/supplier.',
            'issued_date.required'             => 'PO Date is required.',
            'items.required'                   => 'At least one item is required.',
            'items.min'                        => 'At least one item is required.',
            'items.*.item_no.required'         => 'Item No. is required for every item.',
            'items.*.description.required'     => 'Description is required for every item.',
            'items.*.quantity.required'        => 'Quantity is required for every item.',
            'items.*.quantity.min'             => 'Quantity must be at least 1.',
        ]);

        $vendor = Vendor::where('supplier_id', $request->supplier_id)->first();
        if (!$vendor) {
            return back()->withErrors(['supplier_id' => 'Selected vendor not found.'])->withInput();
        }

        $itemsData = array_values(array_map(fn($i) => [
            'item_no'     => trim($i['item_no']),
            'description' => trim($i['description']),
            'quantity'    => (int) $i['quantity'],
        ], $request->items));

        $itemsJson   = json_encode($itemsData, JSON_UNESCAPED_UNICODE);
        $firstItemNo = $itemsData[0]['item_no'];
        $firstQty    = $itemsData[0]['quantity'];

        DB::transaction(function () use ($request, $vendor, $itemsJson, $firstItemNo, $firstQty) {
            $po = PurchaseOrder::create([
                'po_number'        => $this->generatePoNumber(),
                'ktm_project_ref'  => $request->ktm_project_ref,
                'description'      => $request->description,
                'vendor_number'    => $vendor->vendor_number,
                'supplier_id'      => $vendor->supplier_id,
                'amount'           => $request->amount ?? 0,
                'status'           => 'approved',
                'issued_date'      => $request->issued_date,
                'expiry_date'      => $request->expiry_date,
                'notes'            => $request->notes,
                'created_by'       => session('username'),
                'item_no'          => $firstItemNo,
                'item_description' => $itemsJson,
                'item_quantity'    => $firstQty,
            ]);

            $this->notifyVendor($vendor, $po);

            // Store PO ID for redirect after transaction
            $this->createdPoId     = $po->po_id;
            $this->createdPoNumber = $po->po_number;
        });

        return redirect()->route('admin.purchase-orders.show', $this->createdPoId)
            ->with('success', "Purchase Order {$this->createdPoNumber} created and approved. Vendor has been notified.");
    }

    // ── Show ──────────────────────────────────────────────────────────

    public function show(int $id)
    {
        $po     = PurchaseOrder::findOrFail($id);
        $vendor = $po->vendor_number
            ? Vendor::where('vendor_number', $po->vendor_number)->first()
            : null;
        return view('shared.admin.purchase-orders.show', compact('po', 'vendor'));
    }

    // ── Print view (printable PO document) ───────────────────────────

    public function printView(int $id)
    {
        $po     = PurchaseOrder::findOrFail($id);
        $vendor = $po->vendor_number
            ? Vendor::where('vendor_number', $po->vendor_number)->first()
            : null;
        return view('shared.admin.purchase-orders.print', compact('po', 'vendor'));
    }

    // ── Edit / Update ─────────────────────────────────────────────────

    public function edit(int $id)
    {
        $po      = PurchaseOrder::findOrFail($id);
        $vendors = Vendor::active()->orderBy('supplier_name')->get(['supplier_id', 'vendor_number', 'supplier_name']);
        return view('shared.admin.purchase-orders.edit', compact('po', 'vendors'));
    }

    public function update(Request $request, int $id)
    {
        $po = PurchaseOrder::findOrFail($id);

        $request->validate([
            'ktm_project_ref'          => 'required|string|max:200',
            'description'              => 'nullable|string|max:1000',
            'supplier_id'              => 'required|integer',
            'amount'                   => 'nullable|numeric|min:0',
            'issued_date'              => 'required|date',
            'expiry_date'              => 'nullable|date|after_or_equal:issued_date',
            'notes'                    => 'nullable|string|max:2000',
            'status'                   => 'required|in:draft,approved,cancelled',
            'items'                    => 'required|array|min:1',
            'items.*.item_no'          => 'required|string|max:50',
            'items.*.description'      => 'required|string|max:500',
            'items.*.quantity'         => 'required|integer|min:1',
            'document'                 => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], [
            'ktm_project_ref.required'         => 'KTM Project Reference is required.',
            'supplier_id.required'             => 'Please select a vendor/supplier.',
            'items.required'                   => 'At least one item is required.',
            'items.min'                        => 'At least one item is required.',
            'items.*.item_no.required'         => 'Item No. is required for every item.',
            'items.*.description.required'     => 'Description is required for every item.',
            'items.*.quantity.required'        => 'Quantity is required for every item.',
            'items.*.quantity.min'             => 'Quantity must be at least 1.',
        ]);

        $vendor = Vendor::where('supplier_id', $request->supplier_id)->first();
        if (!$vendor) {
            return back()->withErrors(['supplier_id' => 'Selected vendor not found.'])->withInput();
        }

        $itemsData = array_values(array_map(fn($i) => [
            'item_no'     => trim($i['item_no']),
            'description' => trim($i['description']),
            'quantity'    => (int) $i['quantity'],
        ], $request->items));

        $itemsJson   = json_encode($itemsData, JSON_UNESCAPED_UNICODE);
        $firstItemNo = $itemsData[0]['item_no'];
        $firstQty    = $itemsData[0]['quantity'];

        $documentPath = $po->document_path;
        if ($request->hasFile('document')) {
            if ($documentPath) {
                Storage::disk('public')->delete($documentPath);
            }
            $documentPath = $request->file('document')->store('po-documents', 'public');
        }

        $wasApproved = $po->status === 'approved';

        DB::transaction(function () use ($request, $po, $vendor, $documentPath, $wasApproved, $itemsJson, $firstItemNo, $firstQty) {
            $po->update([
                'ktm_project_ref'  => $request->ktm_project_ref,
                'description'      => $request->description,
                'vendor_number'    => $vendor->vendor_number,
                'supplier_id'      => $vendor->supplier_id,
                'amount'           => $request->amount ?? 0,
                'status'           => $request->status,
                'issued_date'      => $request->issued_date,
                'expiry_date'      => $request->expiry_date,
                'document_path'    => $documentPath,
                'notes'            => $request->notes,
                'item_no'          => $firstItemNo,
                'item_description' => $itemsJson,
                'item_quantity'    => $firstQty,
            ]);

            if (!$wasApproved && $request->status === 'approved') {
                $this->notifyVendor($vendor, $po->fresh());
            }
        });

        return redirect()->route('admin.purchase-orders.show', $po->po_id)
            ->with('success', "Purchase Order {$po->po_number} updated.");
    }

    // ── Notification ──────────────────────────────────────────────────

    private function notifyVendor(Vendor $vendor, PurchaseOrder $po): void
    {
        try {
            $vendorUser = Customer::where('email', $vendor->email)->where('role', 'vendor')->first();
            if ($vendorUser) {
                SupplierNotification::create([
                    'user_id'     => $vendorUser->user_id,
                    'supplier_id' => $vendor->supplier_id,
                    'type'        => 'success',
                    'status'      => 'unread',
                    'content'     => "New Purchase Order Assigned: {$po->po_number} has been issued to you. You may now create a Delivery Order against this PO.",
                    'created_at'  => now(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('PO vendor notification failed: ' . $e->getMessage());
        }
    }

    // ── Instance props used across transaction closure ─────────────────
    private int $createdPoId = 0;
    private string $createdPoNumber = '';
}