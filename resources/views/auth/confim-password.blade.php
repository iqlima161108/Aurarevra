<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>🔐 Konfirmasi Password</h2>
        <p class="subtitle">Masukkan password untuk melanjutkan</p>

        @if(session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div class="input-group">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <button type="submit" class="btn-confirm">
                Konfirmasi
            </button>
        </form>
    </div>
</div>

</body>
</html>