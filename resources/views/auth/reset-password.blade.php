<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/reset.css') }}">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>🔐 Reset Password</h2>
        <p class="subtitle">Masukkan password baru kamu</p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <!-- Token dari email -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="input-group">
                <input type="email" name="email" value="{{ old('email', $request->email) }}" required>
                <label>Email</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" required>
                <label>Password Baru</label>
            </div>

            <div class="input-group">
                <input type="password" name="password_confirmation" required>
                <label>Konfirmasi Password</label>
            </div>

            <button type="submit" class="btn-reset">
                Reset Password
            </button>

            <p class="back">
                <a href="{{ route('login') }}">← Kembali ke Login</a>
            </p>
        </form>
    </div>
</div>

</body>
</html>