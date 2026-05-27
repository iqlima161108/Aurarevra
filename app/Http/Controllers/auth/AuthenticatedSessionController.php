<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses autentikasi saat tombol Sign In diklik.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Validasi kredensial (Email/Username & Password)
        $request->authenticate();

        // 2. Refresh session untuk keamanan dari session fixation
        $request->session()->regenerate();

        // 3. Ambil data user yang berhasil login
        $user = Auth::user();

        /**
         * LOGIKA REDIRECT BERDASARKAN ROLE
         * Memastikan Admin masuk ke dashboard admin, bukan dashboard user.
         */
        if ($user->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        } 
        
        if ($user->role === 'user') {
            return redirect()->intended('/dashboard');
        }

        /** * Default redirect jika role tidak dikenali 
         * Menggunakan konstanta HOME dari RouteServiceProvider.
         */
        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Proses Logout.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}