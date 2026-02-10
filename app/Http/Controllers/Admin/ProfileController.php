<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\VerifyNewEmail;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $user->name = $data['name'];
        $user->phone = $data['phone'] ?? $user->phone;

        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->save();

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profil berhasil diperbarui!',
                'avatar_url' => $user->avatar ? asset('storage/' . $user->avatar) : null,
            ]);
        }

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->input('current_password'), $user->password)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => ['current_password' => ['Password saat ini tidak cocok.']]
                ], 422);
            }
            return back()->withErrors(['current_password' => 'Password saat ini tidak cocok.']);
        }

        $user->password = Hash::make($request->input('new_password'));
        $user->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Password berhasil diubah!'
            ]);
        }

        return back()->with('success', 'Password berhasil diubah!');
    }

    public function sendEmailVerification(Request $request)
    {
    // DEBUG: Log the request
    Log::info('Email verification request:', [
        'method' => $request->method(),
        'url' => $request->fullUrl(),
        'ajax' => $request->ajax(),
        'user_agent' => $request->userAgent(),
        'referer' => $request->header('referer'),
    ]);

    // Handle GET requests
    if ($request->isMethod('get')) {
        // If it's an AJAX request with wrong method, return error
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Method not allowed. Use POST.'
            ], 405);
        }

        // If regular browser request, redirect
        return redirect()->route('admin.profile.edit')
            ->with('error', 'Silakan gunakan formulir untuk mengirim verifikasi email.');
    }

    // Handle POST requests (your existing code)
    $request->validate([
        'new_email' => 'required|email|unique:users,email',
    ]);

        $user = Auth::user();
        $newEmail = $request->input('new_email');

        // Check if email is already taken (additional check)
        if (User::where('email', $newEmail)->where('id', '!=', $user->id)->exists()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => ['new_email' => ['Email sudah digunakan.']]
                ], 422);
            }
            return back()->withErrors(['new_email' => 'Email sudah digunakan.']);
        }

        // Generate signed URL
        $signedUrl = URL::temporarySignedRoute(
            'admin.profile.verifyEmail',
            now()->addMinutes(60),
            ['user_id' => $user->id, 'new_email' => $newEmail]
        );

        try {
            // Send verification email
            Mail::to($newEmail)->send(new VerifyNewEmail($user, $signedUrl));

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Link verifikasi telah dikirim ke alamat email baru: ' . $newEmail
                ]);
            }

            return back()->with('success', 'Link verifikasi telah dikirim ke alamat email baru.');

        } catch (\Exception $e) {
            Log::error('Email verification send failed: ' . $e->getMessage());

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => ['new_email' => ['Gagal mengirim email verifikasi.']]
                ], 422);
            }

            return back()->withErrors(['new_email' => 'Gagal mengirim email verifikasi.']);
        }
    }

    /**
     * Verify and update email from signed URL
     */
    public function verifyEmail(Request $request)
    {
        // Validate the signed URL
        if (!$request->hasValidSignature()) {
            return redirect()->route('admin.profile.edit')
                ->with('error', 'Link verifikasi tidak valid atau telah kedaluwarsa.');
        }

        $userId = $request->input('user_id');
        $newEmail = $request->input('new_email');

        $user = User::findOrFail($userId);

        // Check if email is still available
        if (User::where('email', $newEmail)->where('id', '!=', $user->id)->exists()) {
            return redirect()->route('admin.profile.edit')
                ->with('error', 'Email sudah digunakan oleh pengguna lain.');
        }

        // Store verification data in session instead of updating immediately
        session(['email_verification_pending' => [
            'user_id' => $user->id,
            'new_email' => $newEmail,
            'verified_at' => now(),
        ]]);

        // Redirect to set password page
        return redirect()->route('admin.profile.showSetPassword');
    }

    /**
     * Show set password form after email verification
     */
    public function showSetPassword(Request $request)
    {
        $verificationData = session('email_verification_pending');

        if (!$verificationData) {
            return redirect()->route('admin.profile.edit')
                ->with('error', 'Sesi verifikasi email telah kedaluwarsa. Silakan coba lagi.');
        }

        return view('admin.set-password', [
            'newEmail' => $verificationData['new_email']
        ]);
    }

    /**
     * Set new password and update email
     */
    public function setPassword(Request $request)
    {
        $verificationData = session('email_verification_pending');

        if (!$verificationData) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi verifikasi email telah kedaluwarsa. Silakan coba lagi.'
                ], 400);
            }
            return redirect()->route('admin.profile.edit')
                ->with('error', 'Sesi verifikasi email telah kedaluwarsa. Silakan coba lagi.');
        }

        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::findOrFail($verificationData['user_id']);

        // Double-check email availability
        if (User::where('email', $verificationData['new_email'])->where('id', '!=', $user->id)->exists()) {
            session()->forget('email_verification_pending');
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email sudah digunakan oleh pengguna lain.'
                ], 422);
            }
            return redirect()->route('admin.profile.edit')
                ->with('error', 'Email sudah digunakan oleh pengguna lain.');
        }

        // Update email and password
        $user->email = $verificationData['new_email'];
        $user->password = Hash::make($request->input('password'));
        $user->save();

        // Clear session
        session()->forget('email_verification_pending');

        // Log in the user
        Auth::login($user);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Email dan password berhasil diperbarui!'
            ]);
        }

        return redirect()->route('admin.dashboard')
            ->with('success', 'Email dan password berhasil diperbarui! Selamat datang kembali.');
    }
}
