<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Display the registration form dedicated to peserta accounts.
     */
    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    /**
     * Handle manual registration exclusively for the peserta role.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Role is strictly enforced server-side so registrants can only become peserta.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => User::ROLE_PESERTA,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route($user->dashboardRouteName())
            ->with('status', 'Registrasi peserta berhasil. Selamat datang!');
    }

    /**
     * Display the manual login form.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Authenticate a user manually using the Auth facade.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau kata sandi yang Anda masukkan salah.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        return redirect()
            ->intended(route($user->dashboardRouteName()))
            ->with('status', 'Berhasil masuk sebagai '.ucfirst($user->role).'.');
    }

    /**
     * Log the authenticated user out and invalidate their session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Anda telah keluar dari sistem.');
    }
}
