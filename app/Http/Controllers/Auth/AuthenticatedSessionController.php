<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
public function store(LoginRequest $request): RedirectResponse
{
    // 1. Jalankan autentikasi bawaan (cek email & password)
    $request->authenticate();

    // 2. Cek apakah user tersebut aktif atau tidak
    // Ganti 'is_active' dengan nama kolom status yang abang punya di database (misal: 'status')
    if (auth()->user()->is_active == 0) {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Lempar kembali ke login dengan pesan error
        return redirect('/login')->with('error', 'Maaf, akun Anda telah dinonaktifkan oleh Admin.');
    }

    // 3. Jika aktif, lanjutkan login
    $request->session()->regenerate();
    $request->session()->flash('login_success_alert', true);

    return redirect()->intended(route('dashboard', absolute: false));
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
