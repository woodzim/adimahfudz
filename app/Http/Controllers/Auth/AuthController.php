<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Traits\RedirectsByRole;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    use RedirectsByRole;

    /**
     * Display the login view.
     */
    public function create(): View|RedirectResponse
        {
            \Illuminate\Support\Facades\Log::info('=== AUTHCONTROLLER CREATE - START ===');
            
            if (Auth::check()) {
                $user = Auth::user();
                
                \Illuminate\Support\Facades\Log::info('AuthController - User authenticated', [
                    'id' => $user->id,
                    'role' => $user->role,
                    'is_superadmin' => $user->is_superadmin
                ]);
                
                // TEMPORARY: Direct logic, bypass trait
                echo "<h1>DEBUG: AuthController@create</h1>";
                echo "<pre>";
                echo "User authenticated\n";
                echo "Role: {$user->role}\n";
                echo "is_superadmin: " . ($user->is_superadmin ? 'true' : 'false') . "\n";
                echo "\nDirect check:\n";
                echo "\$user->role === 'super-admin': " . ($user->role === 'super-admin' ? 'TRUE' : 'FALSE') . "\n";
                
                if ($user->role === 'super-admin' || $user->is_superadmin === true) {
                    echo "\n✓ Should redirect to admin dashboard\n";
                    echo "Redirecting now...\n";
                    echo "</pre>";
                    
                    \Illuminate\Support\Facades\Log::info('AuthController - Direct redirect to admin dashboard');
                    return redirect()->route('admin.dashboard');
                } else {
                    echo "\n✗ Would redirect to home\n";
                    echo "</pre>";
                }
                
                exit; // Stop here for debugging
            }
            
            \Illuminate\Support\Facades\Log::info('AuthController - Not authenticated, showing login');
            return view('auth.login');
        }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();
        
        return redirect()->intended(
            $this->getRedirectUrlByRole($user)
        );
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}