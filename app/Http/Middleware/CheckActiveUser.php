<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckActiveUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // 1. Validasi Status Akun
            if (!Auth::user()->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('account_status_error', 'Punten, akun Anda sedang dinonaktifkan oleh administrator.');
            }

            // 2. Logika Penampilan Alert Sukses
            if ($request->session()->has('login_success_alert')) {
                // Kita ubah menjadi session flash untuk dikonsumsi SweetAlert di view
                $request->session()->flash('account_status_success', 'Verifikasi Berhasil. Selamat bekerja!');
                
                // PENTING: Hapus penanda pemicu agar tidak muncul di halaman/menu berikutnya
                $request->session()->forget('login_success_alert');
            }
        }

        return $next($request);
    }

}