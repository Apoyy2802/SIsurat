<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Mail\ResetPasswordMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show login form.
     *
     * @return View
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Show forgot password form.
     *
     * @return View
     */
    public function showForgotPasswordForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send password reset link.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        // Check if user exists
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->with('error', 'Email tidak terdaftar di sistem.');
        }

        // Generate reset token
        $token = Str::random(64);

        // Delete old reset tokens for this email
        DB::table('password_resets')->where('email', $request->email)->delete();

        // Create new reset token
        DB::table('password_resets')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => now(),
        ]);

        // Send reset email
        try {
            Mail::send(new ResetPasswordMail($request->email, $token));
            return back()->with('status', 'Link reset password telah dikirimkan ke email Anda. Periksa folder inbox atau spam.');
        } catch (\Exception $e) {
            \Log::error('Password reset email error: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim email. Silakan coba lagi nanti.');
        }
    }

    /**
     * Show reset password form.
     *
     * @param string $token
     * @return View|RedirectResponse
     */
    public function showResetForm($token)
    {
        $reset = DB::table('password_resets')
            ->where('token', $token)
            ->where('created_at', '>', now()->subHours(1))
            ->first();

        if (!$reset) {
            return redirect()->route('password.request')
                ->with('error', 'Link reset password telah kadaluarsa atau tidak valid.');
        }

        return view('auth.reset-password', ['token' => $token, 'email' => $reset->email]);
    }

    /**
     * Reset password.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'token' => 'required|string',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tidak terdaftar.',
            'token.required' => 'Token tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Password dan konfirmasi password tidak cocok.',
        ]);

        // Verify reset token
        $reset = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->where('created_at', '>', now()->subHours(1))
            ->first();

        if (!$reset) {
            return redirect()->route('password.request')
                ->with('error', 'Link reset password telah kadaluarsa atau tidak valid.');
        }

        // Update user password
        $user = User::where('email', $request->email)->first();
        $user->update(['password' => Hash::make($request->password)]);

        // Delete reset token
        DB::table('password_resets')->where('email', $request->email)->delete();

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }

    /**
     * Handle login request.
     *
     * @param LoginRequest $request
     * @return RedirectResponse
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        // Attempt to login
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Check if user is active
            if (!$user->is_active) {
                Auth::logout();
                return back()->with('error', 'Akun Anda tidak aktif. Hubungi administrator.');
            }

            // Redirect based on role
            return $this->redirectBasedOnRole($user);
        }

        return back()->with('error', 'Email atau password salah.');
    }

    /**
     * Redirect user based on their role.
     *
     * @param \App\Models\User $user
     * @return RedirectResponse
     */
    protected function redirectBasedOnRole($user): RedirectResponse
    {
        $roleName = $user->role->name;

        return match ($roleName) {
            'admin_pusat' => redirect()->route('admin-pusat.dashboard'),
            'atasan_divisi' => redirect()->route('atasan-divisi.dashboard'),
            'admin_divisi' => redirect()->route('admin-divisi.dashboard'),
            default => redirect()->route('login')->with('error', 'Role tidak dikenali.'),
        };
    }

    /**
     * Handle logout request.
     *
     * @return RedirectResponse
     */
    public function logout(): RedirectResponse
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }
}
