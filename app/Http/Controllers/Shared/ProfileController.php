<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Module1\Customer;
use App\Models\Shared\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Customer::where('user_id', session('user_id'))->firstOrFail();
        $role = session('role');

        if ($role === 'vendor' || $role === 'customer') {
            return view('module1.vendor.my-account', compact('user'));
        }

        $view = match($role) {
            'admin'      => 'shared.admin.profile',
            'reviewer'   => 'module4.reviewer.profile',
            'finance'    => 'module4.finance.profile',
            'management' => 'module4.management.profile',
            default      => 'shared.admin.profile',
        };

        return view($view, compact('user'));
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'profile_photo.required' => 'Please select a photo to upload.',
            'profile_photo.image'    => 'The uploaded file must be an image.',
            'profile_photo.mimes'    => 'Accepted formats: JPG, PNG, WEBP.',
            'profile_photo.max'      => 'File size must not exceed 2MB.',
        ]);

        $user = Customer::where('user_id', session('user_id'))->firstOrFail();

        // Delete old photo if it exists
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        // Store with a random UUID filename (no original name exposed)
        $ext  = strtolower($request->file('profile_photo')->getClientOriginalExtension());
        $path = $request->file('profile_photo')->storeAs(
            'profile-photos',
            Str::uuid() . '.' . $ext,
            'public'
        );

        $user->profile_photo_path = $path;
        $user->save();

        try {
            AuditLog::createLog(
                action:         'PROFILE_PHOTO_UPDATED',
                affectedRecord: "User {$user->username} updated their profile picture.",
                officerId:      $user->user_id,
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Profile photo audit log failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Profile picture updated successfully.');
    }

    public function removePhoto()
    {
        $user = Customer::where('user_id', session('user_id'))->firstOrFail();

        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
            $user->profile_photo_path = null;
            $user->save();

            try {
                AuditLog::createLog(
                    action:         'PROFILE_PHOTO_REMOVED',
                    affectedRecord: "User {$user->username} removed their profile picture.",
                    officerId:      $user->user_id,
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Profile photo removal audit log failed: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Profile picture removed.');
    }
}
