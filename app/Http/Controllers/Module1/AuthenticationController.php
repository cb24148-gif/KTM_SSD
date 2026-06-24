<?php

namespace App\Http\Controllers\Module1;

use App\Http\Controllers\Controller;
use App\Models\Module1\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthenticationController extends Controller
{
    /**
     * Show login page
     */
    public function showLoginPage()
    {
        return view('module1.login');
    }

    /**
     * Handle login request (supports email or username)
     */
    public function login(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'credential' => 'required|string',
            'password' => 'required|min:6',
        ], [
            'credential.required' => 'Email or username is required',
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 6 characters',
        ]);

        try {
            // Find user by email or username
            $user = Customer::where('email', $validated['credential'])
                ->orWhere('username', $validated['credential'])
                ->first();

            if (!$user) {
                Log::warning('Login attempt with non-existent credential: ' . $validated['credential']);
                return back()->withErrors([
                    'credential' => 'Invalid email/username or password',
                ])->withInput($request->only('credential'));
            }

            // Check if user is active
            if (!$user->isActive()) {
                Log::warning('Login attempt with inactive account: ' . $user->email);
                return back()->withErrors([
                    'credential' => 'Your account has been deactivated. Please contact support.',
                ])->withInput($request->only('credential'));
            }

            // Verify password
            if (!Hash::check($validated['password'], $user->password_hash)) {
                Log::warning('Failed login attempt for user: ' . $user->email);
                return back()->withErrors([
                    'credential' => 'Invalid email/username or password',
                ])->withInput($request->only('credential'));
            }

            // Update last login
            $user->updateLastLogin();

            // Create session
            session([
                'user_id' => $user->user_id,
                'username' => $user->username,
                'email' => $user->email,
                'role' => $user->role
            ]);

            Log::info('User logged in successfully: ' . $user->email);

            // Redirect based on role
            $role = $user->role;
            $dest = match ($role) {
                'admin'      => 'admin.dashboard',
                'reviewer'   => 'reviewer.dashboard',
                'finance'    => 'finance.dashboard',
                'management' => 'management.dashboard',
                default      => 'vendor.dashboard',
            };
            return redirect()->route($dest)->with('success', 'Welcome, ' . $user->username);

        } catch (\Exception $e) {
            Log::error('Login error: ' . $e->getMessage());
            return back()->withErrors([
                'credential' => 'An error occurred during login. Please try again.',
            ])->withInput($request->only('credential'));
        }
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Log::info('User logged out: ' . session('username'));
        
        session()->flush();
        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }

    /**
     * Show forgot password page
     */
    public function showForgotPasswordPage()
    {
        return view('module1.forgot-password');
    }

    /**
     * Handle password reset request
     */
    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email is required',
            'email.email' => 'Please enter a valid email',
        ]);

        $user = Customer::where('email', $validated['email'])->first();

        if (!$user) {
            // Don't reveal if email exists for security
            Log::info('Password reset request for non-existent email: ' . $validated['email']);
            return back()->with('success', 'If an account with that email exists, a password reset link has been sent.');
        }

        // TODO: Send password reset email with token
        Log::info('Password reset requested for: ' . $user->email);

        return back()->with('success', 'If an account with that email exists, a password reset link has been sent.');
    }
}
