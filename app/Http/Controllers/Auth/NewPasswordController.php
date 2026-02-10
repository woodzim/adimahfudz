<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\PasswordResetRequest;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request): View|RedirectResponse
    {
        // Enforce 15-minute link validity for tokens sent via admin
        $token = $request->route('token');
        $email = $request->query('email') ?? $request->email;

        if ($email) {
            $table = config('auth.passwords.' . config('auth.defaults.passwords') . '.table', 'password_resets');
            $row = DB::table($table)->where('email', $email)->orderBy('created_at', 'desc')->first();
            logger()->info('NewPasswordController checking password reset table', ['table' => $table, 'email' => $email, 'row' => $row]);
            if ($row) {
                // Verify token matches stored hashed token
                if (!Hash::check($token, $row->token)) {
                    return redirect()->route('login')->with('error', 'Tautan reset tidak valid.');
                }

                // Check 15-minute expiry
                $created = Carbon::parse($row->created_at);
                if ($created->lt(Carbon::now()->subMinutes(15))) {
                    return redirect()->route('login')->with('error', 'Tautan reset telah kadaluarsa. Silakan minta ulang.');
                }
            } else {
                return redirect()->route('login')->with('error', 'Tautan reset tidak ditemukan.');
            }
        }

        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        return $status == Password::PASSWORD_RESET
                    ? (function() use ($request, $status) {
                        // On successful reset, delete any pending password reset requests for this email
                        try {
                            PasswordResetRequest::where('email', $request->input('email'))->delete();
                        } catch (\Exception $e) {
                            logger()->warning('Failed to delete PasswordResetRequest after reset', ['email' => $request->input('email'), 'error' => $e->getMessage()]);
                        }
                        return redirect()->route('login')->with('status', __($status));
                    })()
                    : back()->withInput($request->only('email'))
                        ->withErrors(['email' => __($status)]);
    }
}
    