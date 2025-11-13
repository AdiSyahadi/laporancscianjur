<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Maximum login attempts before lockout
     */
    protected $maxAttempts = 5;
    
    /**
     * Lockout duration in seconds (5 minutes)
     */
    protected $decaySeconds = 300;

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect('/');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validate input with password strength requirement
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => [
                'required',
                'string',
                'min:8',
            ],
        ], [
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        // Rate limiting key based on email and IP
        $throttleKey = Str::lower($request->email) . '|' . $request->ip();

        // Check if too many login attempts
        if (RateLimiter::tooManyAttempts($throttleKey, $this->maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $minutes = ceil($seconds / 60);
            
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$minutes} menit.",
            ]);
        }

        // Attempt login
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            // Clear rate limiter on successful login
            RateLimiter::clear($throttleKey);
            
            // Regenerate session for security
            $request->session()->regenerate();
            
            // Log successful login
            \Log::info('Successful login', [
                'email' => $request->email,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'timestamp' => now(),
            ]);
            
            return redirect()->intended('/')->with('success', 'Selamat datang, ' . Auth::user()->name);
        }

        // Increment failed login attempts
        RateLimiter::hit($throttleKey, $this->decaySeconds);
        
        // Get remaining attempts
        $remainingAttempts = $this->maxAttempts - RateLimiter::attempts($throttleKey);
        
        // Log failed login attempt
        \Log::warning('Failed login attempt', [
            'email' => $request->email,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'remaining_attempts' => $remainingAttempts,
            'timestamp' => now(),
        ]);

        // Return error with remaining attempts info
        $errorMessage = 'Email atau password salah.';
        if ($remainingAttempts > 0 && $remainingAttempts <= 3) {
            $errorMessage .= " Sisa percobaan: {$remainingAttempts}x";
        }

        return back()->withErrors([
            'email' => $errorMessage,
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $userName = Auth::user()->name ?? 'Unknown';
        $userEmail = Auth::user()->email ?? 'Unknown';
        
        // Log logout
        \Log::info('User logout', [
            'name' => $userName,
            'email' => $userEmail,
            'ip' => $request->ip(),
            'timestamp' => now(),
        ]);
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login')->with('success', 'Anda berhasil logout.');
    }
}
