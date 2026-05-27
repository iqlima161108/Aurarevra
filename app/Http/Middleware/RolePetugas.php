<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RolePetugas
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && in_array(Auth::user()->role, ['admin', 'petugas'], true)) {
            return $next($request);
        }

        return redirect()
            ->route('dashboard')
            ->with('error', 'Akses petugas hanya untuk akun petugas atau admin.');
    }
}
