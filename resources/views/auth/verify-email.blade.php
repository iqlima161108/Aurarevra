<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Email</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/verify.css') }}">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>📧 Verifikasi Email</h2>
        <p class="subtitle">
            Kami sudah mengirim link verifikasi ke email kamu.<br>
            Silakan cek inbox atau spam.
        </p>

        @if (session('message'))
            <div class="success">
                {{ session('message') }}
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-send">
                Kirim Ulang Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                Logout
            </button>
        </form>
    </div>
</div>

</body>
</html>