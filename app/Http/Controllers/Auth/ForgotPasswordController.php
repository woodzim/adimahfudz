<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PasswordResetRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class ForgotPasswordController extends Controller
{
    /**
     * Show the form for requesting a password reset link.
     */
    public function create()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send password reset link via email.
     */
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $email = $request->input('email');

        // Check if email exists in database
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Email yang diketik tidak terdaftar.');
        }

        // Use Laravel password broker to create a token and store in password_resets
        $token = Password::broker()->createToken($user);

        // Store or update a record in our PasswordResetRequest table for admin tracking
        $existing = PasswordResetRequest::where('email', $user->email)->where('status', 'pending')->first();
        $payload = [
            'user_id' => $user->id,
            'email' => $user->email,
            'phone_whatsapp' => '',
            'type' => 'forgot_password',
            'status' => 'pending',
            'token' => hash('sha256', $token),
        ];

        if ($existing) {
            $existing->update($payload);
        } else {
            PasswordResetRequest::create($payload);
        }

        // Build reset URL (will be validated to 15 minutes on access)
        $resetUrl = url('/reset-password/' . $token . '?email=' . urlencode($user->email));

        // Send email with the reset link using a blade template
        try {
            Mail::send('emails.reset-password', ['user' => $user, 'resetUrl' => $resetUrl], function ($message) use ($user) {
                $message->to($user->email)->subject('Reset Password ADI MAHFUDZ WUHADJI');
            });
        } catch (\Exception $e) {
            // Log but continue to redirect with success to avoid revealing mail failures to users
            logger()->error('Failed to send reset email: ' . $e->getMessage());
        }

        return redirect()->route('login')->with('success', 'Link reset password telah dikirim ke email Anda. Silakan cek email Anda.');
    }

    /**
     * Show contact admin form.
     */
    public function showContactAdmin()
    {
        return view('auth.contact-admin');
    }

    /**
     * Submit contact admin request.
     */
    public function submitContactAdmin(Request $request)
    {
        $request->validate([
            'request_type' => 'required|in:forgot_email,forgot_password',
            'email' => 'required|email',
            'whatsapp' => ['required', function ($attribute, $value, $fail) {
                // Normalize: remove non-digits, convert leading 0 to 62, accept +62
                $digits = preg_replace('/\D+/', '', $value);
                if (strlen($digits) < 9) {
                    $fail('Nomor WhatsApp tidak valid');
                    return;
                }
                // If starts with 0 -> replace with 62
                if (str_starts_with($digits, '0')) {
                    $digits = '62' . ltrim($digits, '0');
                }
                // If starts with country code without plus (e.g., 62...) accept
                if (!preg_match('/^62[0-9]{7,}$/', $digits)) {
                    $fail('Nomor WhatsApp harus diawali dengan 0 atau +62 dan berisi angka yang valid');
                }
            }],
        ]);

        // Get the email from the form
        $email = $request->input('email');

        // Find user by email
        $user = User::where('email', $email)->first();

        // Create password reset request (with or without user_id)
        // Normalize and store phone in international digits without '+' (e.g. 62821...)
        $raw = $request->input('whatsapp');
        $digits = preg_replace('/\D+/', '', $raw);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . ltrim($digits, '0');
        }

        // If a pending request exists for this email, update it instead of creating a new one
        $existing = PasswordResetRequest::where('email', $email)->where('status', 'pending')->first();
        $data = [
            'user_id' => $user?->id,
            'email' => $email,
            'phone_whatsapp' => $digits,
            'type' => $request->input('request_type'),
            'status' => 'pending',
        ];

        if ($existing) {
            $existing->update($data);
        } else {
            PasswordResetRequest::create($data);
        }

        return redirect()->route('login')->with('success', 'Permintaan Anda telah dikirim ke admin. Admin akan menghubungi Anda melalui WhatsApp.');
    }
}
