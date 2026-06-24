<?php

namespace App\Http\Controllers\Shared\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module1\Customer;
use App\Models\Module1\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = Customer::orderBy('role')->orderBy('username')->get();

        $suppliersByEmail = Vendor::whereIn('email', $users->pluck('email'))
            ->get()
            ->keyBy('email');

        return view('shared.admin.users.index', compact('users', 'suppliersByEmail'));
    }

    public function create()
    {
        return view('shared.admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50|unique:customers,username',
            'email'    => 'required|email|unique:customers,email',
            'role'     => 'required|in:admin,reviewer,finance,management',
            'password' => 'required|string|min:8|confirmed',
            'status'   => 'required|in:active,inactive',
        ], [
            'role.in' => 'Invalid role. Vendor accounts are managed through the supplier registry, not created manually.',
        ]);

        Customer::create([
            'username'      => $validated['username'],
            'email'         => $validated['email'],
            'role'          => $validated['role'],
            'password_hash' => Hash::make($validated['password']),
            'status'        => $validated['status'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$validated['username']}' created successfully.");
    }

    public function edit(int $id)
    {
        $user = Customer::findOrFail($id);

        $linkedSupplier = null;
        if ($user->role === 'vendor') {
            $linkedSupplier = Vendor::where('email', $user->email)->first();
        }

        return view('shared.admin.users.edit', compact('user', 'linkedSupplier'));
    }

    public function update(Request $request, int $id)
    {
        $user = Customer::findOrFail($id);

        $rules = [
            'username' => "required|string|max:50|unique:customers,username,{$id},user_id",
            'role'     => 'required|in:admin,vendor,reviewer,finance,management',
            'status'   => 'required|in:active,inactive',
            'password' => 'nullable|string|min:8|confirmed',
        ];

        if ($user->role !== 'vendor') {
            $rules['email'] = "required|email|unique:customers,email,{$id},user_id";
        }

        $validated = $request->validate($rules);

        $data = [
            'username' => $validated['username'],
            'role'     => $validated['role'],
            'status'   => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $data['password_hash'] = Hash::make($validated['password']);
        }

        if ($user->role !== 'vendor' && !empty($validated['email'])) {
            $data['email'] = $validated['email'];
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$user->username}' updated successfully.");
    }

    public function destroy(int $id)
    {
        $user = Customer::findOrFail($id);

        if ($user->user_id === session('user_id')) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $username = $user->username;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$username}' deleted.");
    }
}
