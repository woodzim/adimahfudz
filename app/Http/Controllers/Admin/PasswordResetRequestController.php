<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Response;

class PasswordResetRequestController extends Controller
{
    /**
     * Get all pending password reset requests.
     */
    public function getPendingRequests()
    {
        $requests = PasswordResetRequest::where('status', 'pending')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $requests,
            'count' => $requests->count(),
        ]);
    }

    /**
     * Preview the reset email content for a specific request.
     */
    public function previewEmail(PasswordResetRequest $resetRequest)
    {
        $user = $resetRequest->user ?? User::where('email', $resetRequest->email)->first();
        if (!$user) {
            abort(404, 'User not found');
        }

        // Ensure token exists in password_resets; create token if needed
        $token = Password::broker()->createToken($user);
            logger()->info('previewEmail created token', ['email' => $user->email, 'token' => $token]);
        $resetUrl = url('/reset-password/' . $token . '?email=' . urlencode($user->email));

        return view('admin.passwords.preview-email', [
            'request' => $resetRequest,
            'user' => $user,
            'resetUrl' => $resetUrl,
        ]);
    }

    /**
     * Send the reset email now (admin-triggered). Returns JSON.
     */
    public function sendEmailNow(Request $request, PasswordResetRequest $resetRequest)
    {
        $user = $resetRequest->user ?? User::where('email', $resetRequest->email)->first();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        $token = Password::broker()->createToken($user);
            logger()->info('sendEmailNow created token', ['email' => $user->email, 'token' => $token]);
        $resetUrl = url('/reset-password/' . $token . '?email=' . urlencode($user->email));

        try {
            Mail::send('emails.reset-password', ['user' => $user, 'resetUrl' => $resetUrl], function ($message) use ($user) {
                $message->to($user->email)->subject('Reset Password ADI MAHFUDZ WUHADJI');
            });
            // Mark request as resolved after sending
            $resetRequest->markAsResolved();
        } catch (\Exception $e) {
            logger()->error('Admin sendEmailNow failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal mengirim email. Lihat log.'], 500);
        }

        return response()->json(['success' => true, 'message' => 'Email reset terkirim (atau dicatat ke log pada mode "log").', 'reset_url' => $resetUrl]);
    }

    /**
     * Send password reset form to user via email.
     */
    public function sendResetForm(Request $request, PasswordResetRequest $resetRequest)
    {
        $request->validate([
            'action' => 'required|in:send_reset,reject'
        ]);

        if ($request->input('action') === 'send_reset') {
            // Ensure we have the user
            $user = $resetRequest->user ?? User::where('email', $resetRequest->email)->first();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);
            }

            // Create a password reset token using Laravel broker (stores hashed token in password_resets table)
            $token = Password::broker()->createToken($user);
                logger()->info('sendResetForm created token', ['email' => $user->email, 'token' => $token]);

            // Build reset URL including email as query so the reset form pre-fills email
            $resetUrl = url('/reset-password/' . $token . '?email=' . urlencode($user->email));

            // Do NOT mark as resolved yet — wait until admin actually sends the email

            // Prepare WhatsApp link if phone exists
            $phone = $resetRequest->phone_whatsapp ?: '';
            $waUrl = null;
            if (!empty($phone)) {
                // phone stored as digits like 62821...; wa.me expects digits without +
                $phoneDigits = preg_replace('/\D+/', '', $phone);
                $message = "Halo, kami telah menyiapkan tautan reset password Anda: {$resetUrl}";
                $waUrl = 'https://wa.me/' . $phoneDigits . '?text=' . urlencode($message);
            }

            return response()->json([
                'success' => true,
                'message' => 'Form reset password siap dikirim.',
                'reset_url' => $resetUrl,
                'wa_url' => $waUrl,
            ]);
        } else {
            // Reject the request
            $resetRequest->markAsResolved();

            return response()->json([
                'success' => true,
                'message' => 'Permintaan telah ditolak.'
            ]);
        }
    }

    /**
     * Reset user password directly from admin.
     */
    public function resetUserPassword(Request $request, PasswordResetRequest $resetRequest)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Verify email matches
        if ($request->input('email') !== $resetRequest->email) {
            return response()->json([
                'success' => false,
                'message' => 'Email tidak cocok dengan email permintaan.'
            ], 422);
        }

        // Find user by email
        $user = User::where('email', $request->input('email'))->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Email tidak ditemukan dalam sistem.'
            ], 404);
        }

        // Update password
        $user->update([
            'password' => bcrypt($request->input('password')),
        ]);

        // Mark request as resolved
        $resetRequest->markAsResolved();

        return response()->json([
            'success' => true,
            'message' => 'Password pengguna berhasil direset.'
        ]);
    }

    /**
     * Get count of pending requests (for notification badge).
     */
    public function getPendingCount()
    {
        $count = PasswordResetRequest::where('status', 'pending')->count();
        return response()->json(['count' => $count]);
    }
}
