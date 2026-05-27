<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Secure Portal</title>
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
            overflow: hidden;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 45px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            text-align: center;
            color: #fff;
        }

        h2 { font-size: 24px; margin-bottom: 30px; font-weight: 600; letter-spacing: -0.5px; }
        .form-group { position: relative; margin-bottom: 20px; }

        input {
            width: 100%;
            padding: 16px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #fff;
            outline: none;
            transition: all 0.3s ease;
        }

        input:focus {
            border-color: #7c3aed;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 15px rgba(124, 58, 237, 0.3);
        }

        button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #7c3aed, #db2777);
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, filter 0.3s;
            margin-top: 10px;
        }

        button:hover {
            filter: brightness(1.2);
            transform: translateY(-2px);
        }

        .error-message {
            background: rgba(220, 38, 38, 0.2);
            color: #ff8a8a;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid rgba(220, 38, 38, 0.3);
            text-align: left;
        }

        .success-message {
            background: rgba(16, 185, 129, 0.2);
            color: #6ee7b7;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        a { color: #a78bfa; text-decoration: none; font-weight: 600; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Login Access</h2>

    {{-- Error Handling --}}
    @if($errors->any())
        <div class="error-message">
            <ul style="list-style: none; padding: 0; margin: 0;">
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Success Message --}}
    @if(session('success'))
        <div class="success-message">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- ACTION DISARANKAN PAKAI URL LANGSUNG '/login' KALAU ROUTE NAME SERING ERROR --}}
    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="form-group">
            <input type="text" name="login" placeholder="Email atau Username" value="{{ old('login') }}" required autofocus>
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit">SIGN IN</button>
    </form>

    <p style="margin-top:25px; font-size: 0.85rem; color: #94a3b8;">
        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
    </p>
</div>

</body>
</html>
