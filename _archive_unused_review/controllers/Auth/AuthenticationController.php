<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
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
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'Email is required',
            'email.email' => 'Please enter a valid email',
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 6 characters',
        ]);

        try {
            // Find user by email
            $user = Customer::where('email', $validated['email'])->first();

            if (!$user) {
                Log::warning('Login attempt with non-existent email: ' . $validated['email']);
                return back()->withErrors([
                    'email' => 'Invalid email or password',
                ])->withInput($request->only('email'));
            }

            // Check if user is active
            if (!$user->isActive()) {
                Log::warning('Login attempt with inactive account: ' . $user->email);
                return back()->withErrors([
                    'email' => 'Your account has been deactivated. Please contact support.',
                ])->withInput($request->only('email'));
            }

            // Verify password
            if (!Hash::check($validated['password'], $user->password_hash)) {
                Log::warning('Failed login attempt for user: ' . $user->email);
                return back()->withErrors([
                    'email' => 'Invalid email or password',
                ])->withInput($request->only('email'));
            }

            // Update last login
            $user->updateLastLogin();

            // Create session
            session(['user_id' => $user->user_id, 'username' => $user->username, 'role' => $user->role]);

            Log::info('User logged in successfully: ' . $user->email);

            // Redirect based on role
            if ($user->hasRole('admin') || $user->hasRole('manager')) {
                return redirect()->route('dashboard')->with('success', 'Welcome back, ' . $user->username);
            } else {
                return redirect()->route('vendor.dashboard')->with('success', 'Welcome, ' . $user->username);
            }

        } catch (\Exception $e) {
            Log::error('Login error: ' . $e->getMessage());
            return back()->withErrors([
                'email' => 'An error occurred during login. Please try again.',
            ])->withInput($request->only('email'));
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
        return view('auth.forgot-password');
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
