<?php

namespace App\Http\Controllers\Shared\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module2\DeliveryCompany;
use Illuminate\Http\Request;

class ReceivingCompanyController extends Controller
{
    public function index()
    {
        $companies = DeliveryCompany::orderBy('company_name')->get();
        return view('shared.admin.receiving-companies.index', compact('companies'));
    }

    public function create()
    {
        return view('shared.admin.receiving-companies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name'   => 'required|string|max:200',
            'contact_person' => 'nullable|string|max:150',
            'email'          => 'nullable|email|max:150',
            'phone'          => 'nullable|string|max:50',
            'address'        => 'nullable|string|max:500',
            'status'         => 'required|in:active,inactive',
        ]);

        DeliveryCompany::create($validated);

        return redirect()->route('admin.receiving-companies.index')
            ->with('success', "Company '{$validated['company_name']}' added successfully.");
    }

    public function edit(int $id)
    {
        $company = DeliveryCompany::findOrFail($id);
        return view('shared.admin.receiving-companies.edit', compact('company'));
    }

    public function update(Request $request, int $id)
    {
        $company = DeliveryCompany::findOrFail($id);

        $validated = $request->validate([
            'company_name'   => 'required|string|max:200',
            'contact_person' => 'nullable|string|max:150',
            'email'          => 'nullable|email|max:150',
            'phone'          => 'nullable|string|max:50',
            'address'        => 'nullable|string|max:500',
            'status'         => 'required|in:active,inactive',
        ]);

        $company->update($validated);

        return redirect()->route('admin.receiving-companies.index')
            ->with('success', "Company '{$company->company_name}' updated.");
    }

    public function destroy(int $id)
    {
        $company = DeliveryCompany::findOrFail($id);
        $name = $company->company_name;
        $company->delete();

        return redirect()->route('admin.receiving-companies.index')
            ->with('success', "Company '{$name}' deleted.");
    }
}
