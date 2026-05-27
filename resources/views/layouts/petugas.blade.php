<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Petugas') - Aurarevra</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            min-height: 100vh;
            overflow-x: hidden;
            background:
                radial-gradient(circle at top left, rgba(16, 185, 129, .24), transparent 28%),
                radial-gradient(circle at bottom right, rgba(14, 165, 233, .20), transparent 30%),
                linear-gradient(135deg, #052e2b 0%, #0f172a 52%, #111827 100%);
            color: white;
        }

        .petugas-panel {
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .11);
            box-shadow: 0 18px 55px rgba(0, 0, 0, .17);
            backdrop-filter: blur(18px);
        }

        .petugas-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 60;
            width: 300px;
            height: 100vh;
            max-height: 100vh;
            overflow: hidden;
            overscroll-behavior: contain;
            background: rgba(2, 44, 34, .96);
            border-right: 1px solid rgba(255, 255, 255, .10);
            transform: translateX(-100%);
            transition: transform .3s ease;
            scrollbar-width: thin;
            scrollbar-color: rgba(52, 211, 153, .48) rgba(255, 255, 255, .06);
        }

        .petugas-sidebar::-webkit-scrollbar { width: 8px; }
        .petugas-sidebar::-webkit-scrollbar-track { background: rgba(255, 255, 255, .06); }
        .petugas-sidebar::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #34d399, #38bdf8);
            border-radius: 999px;
        }

        .petugas-sidebar.open { transform: translateX(0); }

        .petugas-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 16px;
            border-radius: 16px;
            color: #d1fae5;
            font-weight: 800;
            transition: .2s ease;
        }

        .petugas-link:hover {
            background: rgba(255, 255, 255, .09);
            color: white;
            transform: translateX(4px);
        }

        .petugas-link.active {
            color: white;
            background: linear-gradient(135deg, #10b981, #0891b2, #2563eb);
            box-shadow: 0 14px 30px rgba(16, 185, 129, .22);
        }

        .petugas-overlay {
            position: fixed;
            inset: 0;
            z-index: 50;
            background: rgba(2, 6, 23, .55);
            backdrop-filter: blur(6px);
            display: none;
        }

        .petugas-overlay.show { display: block; }

        .gradient-text {
            background: linear-gradient(135deg, #86efac, #67e8f9, #93c5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }

        .modal-shell {
            position: fixed;
            inset: 0;
            z-index: 120;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            background: rgba(2, 6, 23, .70);
            backdrop-filter: blur(10px);
        }

        .modal-shell.show { display: flex; }

        .modal-card {
            width: min(100%, 480px);
            background: rgba(5, 46, 43, .96);
            border: 1px solid rgba(255, 255, 255, .12);
            box-shadow: 0 24px 70px rgba(0, 0, 0, .35);
            border-radius: 28px;
        }

        @media (min-width: 1024px) {
            .petugas-sidebar { transform: translateX(0); }
            .petugas-shell {
                margin-left: 300px;
                width: calc(100% - 300px);
            }
            .petugas-toggle { display: none; }
        }
    </style>

    @stack('styles')
</head>
<body>
@php
    $petugasUser = auth()->user();
    $petugasName = $petugasUser->nama ?? $petugasUser->name ?? 'Petugas';
    $petugasInitial = strtoupper(substr($petugasName, 0, 1));
    $petugasRole = ucfirst($petugasUser->role ?? 'petugas');
    $petugasPhoto = $petugasUser?->foto_url;
    $pendingBorrowCount = \App\Models\Peminjaman::where('status_peminjaman', 'menunggu')->count();
    $pendingReturnCount = \App\Models\Peminjaman::where('status_pengembalian', 'menunggu')->count();
    $newMessageCount = class_exists(\App\Models\ContactMessage::class)
        ? \App\Models\ContactMessage::where('status', 'baru')->count()
        : 0;
    $petugasNotifTotal = $pendingBorrowCount + $pendingReturnCount + $newMessageCount;
@endphp

<div id="petugasOverlay" class="petugas-overlay" onclick="togglePetugasSidebar()"></div>

<aside id="petugasSidebar" class="petugas-sidebar p-6 flex flex-col">
    <div class="flex-shrink-0 flex items-center gap-4 mb-6">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-400 via-cyan-500 to-blue-600 flex items-center justify-center text-2xl shadow-xl">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <div>
            <h1 class="text-2xl font-black leading-tight">Aurarevra</h1>
            <p class="text-sm text-emerald-100/70 font-semibold">Petugas Library</p>
        </div>
    </div>

    <nav class="space-y-2 flex-1 min-h-0 overflow-y-auto pr-1">
        <a href="{{ route('petugas.dashboard') }}" class="petugas-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house w-5 text-emerald-200"></i>
            Dashboard
        </a>
        <a href="{{ route('petugas.buku') }}" class="petugas-link {{ request()->routeIs('petugas.buku') ? 'active' : '' }}">
            <i class="fa-solid fa-book w-5 text-cyan-200"></i>
            Data Buku
        </a>
        <a href="{{ route('petugas.user') }}" class="petugas-link {{ request()->routeIs('petugas.user') ? 'active' : '' }}">
            <i class="fa-solid fa-users w-5 text-blue-200"></i>
            Data User
        </a>
        <a href="{{ route('petugas.denda') }}" class="petugas-link {{ request()->routeIs('petugas.denda*') ? 'active' : '' }}">
            <i class="fa-solid fa-money-bill-wave w-5 text-red-200"></i>
            Denda
        </a>
        <a href="{{ route('petugas.riwayat') }}" class="petugas-link {{ request()->routeIs('petugas.riwayat') ? 'active' : '' }}">
            <i class="fa-solid fa-clock-rotate-left w-5 text-amber-200"></i>
            Riwayat
        </a>
        <a href="{{ route('petugas.laporan') }}" class="petugas-link {{ request()->routeIs('petugas.laporan') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-line w-5 text-yellow-200"></i>
            Laporan
        </a>
        <a href="{{ route('petugas.pesan') }}" class="petugas-link {{ request()->routeIs('petugas.pesan') ? 'active' : '' }}">
            <i class="fa-solid fa-comments w-5 text-sky-200"></i>
            Pesan
        </a>
        <a href="{{ route('petugas.peraturan') }}" class="petugas-link {{ request()->routeIs('petugas.peraturan') ? 'active' : '' }}">
            <i class="fa-solid fa-scale-balanced w-5 text-pink-200"></i>
            Peraturan
        </a>
    </nav>

    <div class="flex-shrink-0 mt-5 pt-5 border-t border-white/10">
        <a href="{{ route('profile.edit') }}" class="rounded-2xl bg-white/10 border border-white/10 p-3 flex items-center gap-3 mb-4 hover:bg-white/15 transition {{ request()->routeIs('profile.*') ? 'ring-2 ring-emerald-200/70' : '' }}">
            @if($petugasPhoto)
                <img src="{{ $petugasPhoto }}" alt="{{ $petugasName }}" class="w-11 h-11 rounded-xl object-cover bg-emerald-950">
            @else
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-400 to-cyan-500 flex items-center justify-center font-black">
                    {{ $petugasInitial }}
                </div>
            @endif
            <p class="font-black">Profil</p>
        </a>

        <form id="petugasLogoutForm" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
        <button type="button" onclick="openPetugasModal('petugasLogoutModal')" class="w-full rounded-2xl border border-red-400/30 bg-red-500/10 px-4 py-3 text-red-200 font-black hover:bg-red-500 hover:text-white transition">
            <i class="fa-solid fa-right-from-bracket mr-2"></i>
            Logout
        </button>
    </div>
</aside>

<div class="petugas-shell min-h-screen">
    <header class="px-5 md:px-8 py-6 flex items-center justify-between gap-4">
        <button type="button" onclick="togglePetugasSidebar()" class="petugas-toggle petugas-panel w-14 h-14 rounded-2xl text-xl hover:bg-white/10 transition">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="min-w-0">
            <p class="text-sm font-black uppercase tracking-[.18em] text-emerald-200">Aurarevra Petugas</p>
            <h1 class="text-2xl md:text-3xl font-black truncate">@yield('page_title', 'Dashboard')</h1>
        </div>

        <div class="hidden sm:flex items-center gap-3">
            <details class="relative">
                <summary class="petugas-panel cursor-pointer h-14 w-14 rounded-2xl flex items-center justify-center text-xl hover:bg-white/10 transition relative">
                    <i class="fa-solid fa-bell"></i>
                    @if($petugasNotifTotal > 0)
                        <span class="absolute -right-1 -top-1 min-w-6 h-6 rounded-full bg-red-500 px-1 text-xs font-black flex items-center justify-center">{{ $petugasNotifTotal }}</span>
                    @endif
                </summary>
                <div class="absolute right-0 mt-3 w-80 petugas-panel rounded-[24px] p-4 z-50">
                    <h3 class="font-black text-lg">Notifikasi</h3>
                    <div class="mt-3 space-y-2 text-sm">
                        <a href="{{ route('petugas.laporan') }}" class="block rounded-2xl bg-white/10 border border-white/10 p-3 hover:bg-white/15 transition">
                            <span class="font-black text-amber-100">{{ $pendingBorrowCount }}</span>
                            <span class="text-emerald-50/80 font-bold">pengajuan peminjaman menunggu.</span>
                        </a>
                        <a href="{{ route('petugas.laporan') }}" class="block rounded-2xl bg-white/10 border border-white/10 p-3 hover:bg-white/15 transition">
                            <span class="font-black text-cyan-100">{{ $pendingReturnCount }}</span>
                            <span class="text-emerald-50/80 font-bold">pengajuan pengembalian menunggu.</span>
                        </a>
                        <a href="{{ route('petugas.pesan') }}" class="block rounded-2xl bg-white/10 border border-white/10 p-3 hover:bg-white/15 transition">
                            <span class="font-black text-sky-100">{{ $newMessageCount }}</span>
                            <span class="text-emerald-50/80 font-bold">pesan kontak baru.</span>
                        </a>
                    </div>
                </div>
            </details>

            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 petugas-panel rounded-2xl px-4 py-3 hover:bg-white/10 transition {{ request()->routeIs('profile.*') ? 'ring-2 ring-emerald-200/70' : '' }}">
            @if($petugasPhoto)
                <img src="{{ $petugasPhoto }}" alt="{{ $petugasName }}" class="w-10 h-10 rounded-xl object-cover bg-emerald-950">
            @else
                <div class="w-10 h-10 rounded-xl bg-white text-emerald-900 flex items-center justify-center font-black">
                    {{ $petugasInitial }}
                </div>
            @endif
            <div>
                <p class="text-sm font-black">{{ $petugasName }}</p>
                <p class="text-xs font-bold text-emerald-100/75">{{ $petugasRole }}</p>
            </div>
            </a>
        </div>
    </header>

    <main class="px-5 md:px-8 pb-12">
        @if(session('success'))
            <div class="petugas-panel mb-6 rounded-2xl p-4 text-emerald-100 font-bold flex items-center gap-3">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="petugas-panel mb-6 rounded-2xl p-4 text-red-200 font-bold flex items-center gap-3">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>

<div id="petugasLogoutModal" class="modal-shell" aria-hidden="true">
    <div class="modal-card p-6 relative">
        <button type="button" onclick="closePetugasModal('petugasLogoutModal')" class="absolute right-5 top-5 h-10 w-10 rounded-2xl bg-white/10 text-white hover:bg-white/15 transition">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div class="pr-12">
            <div class="h-14 w-14 rounded-2xl bg-red-500/15 text-red-200 flex items-center justify-center text-2xl">
                <i class="fa-solid fa-right-from-bracket"></i>
            </div>
            <h3 class="mt-5 text-2xl font-black">Keluar dari Aurarevra?</h3>
            <p class="mt-2 text-emerald-50/75 font-semibold">Sesi petugas akan ditutup dan kamu kembali ke halaman login.</p>
        </div>
        <div class="mt-6 grid grid-cols-2 gap-3">
            <button type="button" onclick="closePetugasModal('petugasLogoutModal')" class="rounded-2xl bg-white/10 border border-white/10 px-4 py-3 font-black hover:bg-white/15 transition">
                Batal
            </button>
            <button type="button" onclick="document.getElementById('petugasLogoutForm').submit()" class="rounded-2xl bg-red-500 px-4 py-3 font-black text-white hover:bg-red-600 transition">
                Logout
            </button>
        </div>
    </div>
</div>

<script>
    function togglePetugasSidebar() {
        document.getElementById('petugasSidebar').classList.toggle('open');
        document.getElementById('petugasOverlay').classList.toggle('show');
    }

    function openPetugasModal(id) {
        document.getElementById(id)?.classList.add('show');
    }

    function closePetugasModal(id) {
        document.getElementById(id)?.classList.remove('show');
    }
</script>

@stack('scripts')
</body>
</html>
