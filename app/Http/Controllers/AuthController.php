<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LOGIN VIEW
    |--------------------------------------------------------------------------
    */
    public function showLogin()
    {
        return view('auth.login');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES LOGIN
    |--------------------------------------------------------------------------
    */
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|email',
            'password' => 'required',
        ], [
            'login.required' => 'Email wajib diisi!',
            'login.email' => 'Format email tidak valid!',
            'password.required' => 'Password wajib diisi!',
        ]);

        $credentials = [
            'email' => $request->login,
            'password' => $request->password,
        ];

        // LOGIN
        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();

            /*
            |--------------------------------------------------------------------------
            | REDIRECT BERDASARKAN ROLE
            |--------------------------------------------------------------------------
            */

            // ADMIN
            if ($user->role === 'admin') {

                return redirect()
                    ->route('admin.dashboard')
                    ->with('success', 'Login admin berhasil!');
            }

            // PETUGAS
            if ($user->role === 'petugas') {

                return redirect()
                    ->route('petugas.dashboard')
                    ->with('success', 'Login petugas berhasil!');
            }

            // USER
            return redirect()
                ->route('landing')
                ->with('success', 'Login berhasil!');
        }

        // GAGAL LOGIN
        return back()
            ->withErrors([
                'login' => 'Email atau password salah!'
            ])
            ->withInput();
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER VIEW
    |--------------------------------------------------------------------------
    */
    public function showRegister()
    {
        return view('auth.register');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES REGISTER
    |--------------------------------------------------------------------------
    */
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'nama.required' => 'Nama wajib diisi!',
            'email.required' => 'Email wajib diisi!',
            'email.email' => 'Format email tidak valid!',
            'email.unique' => 'Email sudah digunakan!',
            'password.required' => 'Password wajib diisi!',
            'password.min' => 'Password minimal 6 karakter!',
            'password.confirmed' => 'Konfirmasi password tidak cocok!',
        ]);

        /*
        |--------------------------------------------------------------------------
        | USER REGISTER = ROLE USER
        |--------------------------------------------------------------------------
        */

        $user = User::create([
            'nama' => $request->nama,
            'email' => $request->email,

            // PASSWORD HASH
            'password' => Hash::make($request->password),

            // DEFAULT ROLE USER
            'role' => 'user',
        ]);

        // AUTO LOGIN SETELAH REGISTER
        Auth::login($user);

        return redirect()
            ->route('landing')
            ->with('success', 'Pendaftaran berhasil!');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Berhasil logout!');
    }
}
