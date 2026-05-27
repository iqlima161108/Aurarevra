<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aurarevra - Perpustakaan Digital</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            overflow-x: hidden;
        }

        .aurora-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            background: #ffffff;
            background-image:
                radial-gradient(at 0% 0%, hsla(215, 100%, 90%, 1) 0px, transparent 50%),
                radial-gradient(at 100% 0%, hsla(280, 100%, 88%, 1) 0px, transparent 50%),
                radial-gradient(at 100% 100%, hsla(340, 100%, 92%, 1) 0px, transparent 50%),
                radial-gradient(at 0% 100%, hsla(190, 100%, 90%, 1) 0px, transparent 50%),
                radial-gradient(at 50% 50%, hsla(250, 100%, 94%, 1) 0px, transparent 50%);
            filter: blur(60px);
            animation: aurora-move 20s ease infinite alternate;
        }

        @keyframes aurora-move {
            0% {
                transform: scale(1);
            }

            100% {
                transform: scale(1.1) rotate(2deg);
            }
        }

        .blob {
            position: absolute;
            width: 800px;
            height: 800px;
            border-radius: 50%;
            z-index: -1;
            filter: blur(100px);
            opacity: 0.5;
            animation: blob-float 25s infinite alternate;
        }

        .blob-1 {
            background: #dbeafe;
            top: -200px;
            left: -200px;
        }

        .blob-2 {
            background: #fdf2f8;
            bottom: -200px;
            right: -200px;
            animation-delay: -5s;
        }

        @keyframes blob-float {
            0% {
                transform: translate(0, 0) scale(1);
            }

            50% {
                transform: translate(100px, 50px) scale(1.1);
            }

            100% {
                transform: translate(-50px, 100px) scale(0.9);
            }
        }

        .interactive-text {
            transition: all 0.3s ease;
            display: inline-block;
        }

        .interactive-text:hover {
            transform: translateY(-3px) scale(1.02);
            background: linear-gradient(90deg, #3b82f6, #a855f7, #ec4899, #3b82f6);
            background-size: 300% 100%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: rainbow-flow 2s linear infinite;
        }

        @keyframes rainbow-flow {
            0% {
                background-position: 0% 50%;
            }

            100% {
                background-position: 100% 50%;
            }
        }

        .glass {
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.03);
        }

        .modal-shell {
            position: fixed;
            inset: 0;
            z-index: 120;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            background: rgba(15, 23, 42, .45);
            backdrop-filter: blur(10px);
        }

        .modal-shell.show { display: flex; }
    </style>
</head>

<body class="min-h-screen">

    <div class="aurora-bg"></div>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-50 glass px-6 py-4 md:px-20 flex justify-between items-center">

        <div class="flex items-center gap-3">
            <div
                class="w-11 h-11 bg-gradient-to-br from-blue-600 via-purple-500 to-pink-500 rounded-2xl flex items-center justify-center text-white shadow-xl">
                <span class="text-2xl font-black">A</span>
            </div>

            <span class="text-2xl font-bold text-slate-800 tracking-tighter">
                Aurarevra
            </span>
        </div>

        <div class="flex items-center gap-4">

            @auth

                <form id="landingLogoutForm" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
                <button type="button" onclick="openLandingModal()"
                    class="bg-red-500 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg hover:bg-red-600 hover:scale-105 transition-all duration-300 flex items-center gap-2">

                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout

                </button>

            @else

                <a href="{{ route('login') }}"
                    class="text-slate-700 font-bold hover:text-blue-600 transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="bg-slate-900 text-white px-7 py-2.5 rounded-xl font-bold hover:scale-105 transition-all shadow-xl">
                    Daftar
                </a>

            @endauth

        </div>
    </nav>

    <!-- HERO -->
    <main class="relative px-6 md:px-20 pt-28 pb-24 flex flex-col items-center text-center">

        <div
            class="inline-flex items-center gap-2 bg-white/80 text-blue-700 px-6 py-2.5 rounded-full text-[11px] font-black mb-12 border border-white shadow-sm uppercase tracking-[0.4em] interactive-text">

            <i class="fa-solid fa-crown text-amber-500"></i>
            Premium Digital Experience

        </div>

        <h1
            class="text-5xl md:text-[6rem] font-extrabold text-slate-900 leading-[1] max-w-6xl tracking-tight mb-10">

            <span class="interactive-text">
                Jelajahi Dunia Pengetahuan dengan
            </span>

            <span
                class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600 interactive-text">
                Aurarevra
            </span>

        </h1>

        <p class="text-lg md:text-2xl text-slate-500 max-w-3xl leading-relaxed font-medium mb-16">

            Temukan koleksi buku digital, jurnal, dan referensi akademik terbaik
            dalam satu genggaman.

            <span class="text-slate-800 font-semibold italic">
                Cepat, mudah, dan terintegrasi.
            </span>

        </p>

        <!-- BUTTON -->
        <div class="flex flex-wrap justify-center gap-4 mt-8">

            @auth

                <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center justify-center px-12 py-5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-extrabold rounded-2xl shadow-2xl hover:shadow-indigo-300 hover:-translate-y-1 hover:scale-105 transition-all duration-300 text-xl tracking-wide">

                    <i class="fa-solid fa-book-open mr-3"></i>
                    MULAI

                </a>

            @else

                <a href="{{ route('login') }}"
                    class="bg-indigo-600 text-white px-10 py-5 rounded-2xl font-bold text-xl shadow-2xl shadow-indigo-200 hover:bg-indigo-700 hover:scale-105 transition-all">

                    Mulai Membaca Sekarang

                </a>

            @endauth

        </div>

        <!-- STATS -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 w-full max-w-7xl mt-20">

            <div class="glass p-12 rounded-[3rem] group">
                <h3 class="text-6xl font-black text-slate-900 mb-3 interactive-text">
                    4
                </h3>

                <p class="text-slate-500 font-bold uppercase text-[11px] tracking-[0.3em]">
                    Koleksi Pilihan
                </p>
            </div>

            <div class="glass p-12 rounded-[3rem] group">
                <h3 class="text-6xl font-black text-slate-900 mb-3 interactive-text">
                    FREE
                </h3>

                <p class="text-slate-500 font-bold uppercase text-[11px] tracking-[0.3em]">
                    Akses Gratis
                </p>
            </div>

            <div class="glass p-12 rounded-[3rem] group">
                <h3 class="text-6xl font-black text-slate-900 mb-3 interactive-text">
                    LITE
                </h3>

                <p class="text-slate-500 font-bold uppercase text-[11px] tracking-[0.3em]">
                    Ringan & Cepat
                </p>
            </div>

            <div class="glass p-12 rounded-[3rem] group">
                <h3 class="text-6xl font-black text-slate-900 mb-3 interactive-text">
                    24/7
                </h3>

                <p class="text-slate-500 font-bold uppercase text-[11px] tracking-[0.3em]">
                    Akses Cloud
                </p>
            </div>

        </div>
    </main>

    <div id="landingLogoutModal" class="modal-shell">
        <div class="w-full max-w-md rounded-[28px] bg-white/90 border border-white p-6 shadow-2xl relative">
            <button type="button" onclick="closeLandingModal()" class="absolute right-5 top-5 h-10 w-10 rounded-2xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="pr-12">
                <div class="h-14 w-14 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </div>
                <h3 class="mt-5 text-2xl font-black text-slate-950">Keluar dari Aurarevra?</h3>
                <p class="mt-2 text-slate-600 font-semibold">Sesi akun kamu akan ditutup dan kamu kembali ke halaman login.</p>
            </div>
            <div class="mt-6 grid grid-cols-2 gap-3">
                <button type="button" onclick="closeLandingModal()" class="rounded-2xl bg-white border border-slate-200 px-4 py-3 font-black text-slate-700 hover:border-blue-300 transition">
                    Batal
                </button>
                <button type="button" onclick="document.getElementById('landingLogoutForm').submit()" class="rounded-2xl bg-slate-950 px-4 py-3 font-black text-white hover:bg-red-600 transition">
                    Logout
                </button>
            </div>
        </div>
    </div>

    <script>
        function openLandingModal() {
            document.getElementById('landingLogoutModal').classList.add('show');
        }

        function closeLandingModal() {
            document.getElementById('landingLogoutModal').classList.remove('show');
        }
    </script>

</body>
</html>
