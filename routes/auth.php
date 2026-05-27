<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

// ================= LOGIN =================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');

// ================= REGISTER =================
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');

// ================= LOGOUT =================
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ================= FORGOT PASSWORD =================
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request')->middleware('guest');

Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);
    // Laravel handle kirim email
})->name('password.email')->middleware('guest');

// ================= RESET PASSWORD =================
Route::get('/reset-password/{token}', function ($token) {
    return view('auth.reset-password', ['request' => request()]);
})->name('password.reset')->middleware('guest');

Route::post('/reset-password', function (Request $request) {
    // Laravel handle reset password
})->name('password.update')->middleware('guest');

// ================= CONFIRM PASSWORD =================
Route::get('/confirm-password', function () {
    return view('auth.confirm-password');
})->name('password.confirm')->middleware('auth');

Route::post('/confirm-password', function () {
    // Laravel handle confirm
});

// ================= VERIFY EMAIL =================
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/dashboard');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Link verifikasi dikirim ulang!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');