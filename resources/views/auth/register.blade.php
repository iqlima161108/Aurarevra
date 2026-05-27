<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Create Account</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #0f172a;
            background-image: 
                radial-gradient(at 0% 0%, #7c3aed 0px, transparent 50%),
                radial-gradient(at 100% 100%, #db2777 0px, transparent 50%);
        }

        .register-card {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            text-align: center;
            color: #fff;
        }

        h2 { font-size: 24px; margin-bottom: 25px; font-weight: 600; }

        .form-group { position: relative; margin-bottom: 15px; }

        input {
            width: 100%;
            padding: 15px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #fff;
            outline: none;
            transition: 0.3s;
        }

        input:focus { border-color: #7c3aed; background: rgba(255, 255, 255, 0.08); }

        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #7c3aed, #db2777);
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        button:hover { filter: brightness(1.2); transform: translateY(-2px); }

        .error-list { color: #ff8a8a; font-size: 0.8rem; margin-bottom: 15px; text-align: left; }

        a { color: #a78bfa; text-decoration: none; font-weight: 600; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="register-card">
    <h2>Register</h2>

@if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('register.post') }}">
    @csrf

    <input type="text" name="nama" placeholder="Nama Lengkap" required>
    <br><br>

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
    <br><br>

    <button type="submit">DAFTAR</button>
</form>

    <p style="margin-top:20px; font-size: 0.85rem; color: #94a3b8;">
        Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
    </p>
</div>

</body>
</html>
