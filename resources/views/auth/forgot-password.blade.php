<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/forgot.css') }}">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>🔑 Lupa Password</h2>
        <p class="subtitle">Masukkan email untuk reset password</p>

        @if (session('status'))
            <div class="success">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="input-group">
                <input type="email" name="email" required>
                <label>Email</label>
            </div>

            <button type="submit" class="btn-send">
                Kirim Link Reset
            </button>

            <p class="back">
                <a href="{{ route('login') }}">← Kembali ke Login</a>
            </p>
        </form>
    </div>
</div>

</body>
</html>