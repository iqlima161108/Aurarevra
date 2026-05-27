<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Aurarevra</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            min-height: 100vh;
            overflow-x: hidden;
            background:
                radial-gradient(circle at top left, rgba(34, 211, 238, .22), transparent 28%),
                radial-gradient(circle at bottom right, rgba(168, 85, 247, .20), transparent 30%),
                linear-gradient(135deg, #07111f 0%, #0f172a 50%, #111827 100%);
            color: white;
        }

        .aurora-panel {
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .10);
            box-shadow: 0 18px 55px rgba(0, 0, 0, .18);
            backdrop-filter: blur(18px);
        }

        .admin-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 60;
            width: 300px;
            height: 100vh;
            max-height: 100vh;
            overflow: hidden;
            overscroll-behavior: contain;
            background: rgba(2, 6, 23, .96);
            border-right: 1px solid rgba(255, 255, 255, .10);
            transform: translateX(-100%);
            transition: transform .3s ease;
            scrollbar-width: thin;
            scrollbar-color: rgba(34, 211, 238, .45) rgba(255, 255, 255, .06);
        }

        .admin-sidebar::-webkit-scrollbar { width: 8px; }
        .admin-sidebar::-webkit-scrollbar-track { background: rgba(255, 255, 255, .06); }
        .admin-sidebar::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #22d3ee, #8b5cf6);
            border-radius: 999px;
        }

        .admin-sidebar.open { transform: translateX(0); }

        .admin-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 16px;
            border-radius: 16px;
            color: #cbd5e1;
            font-weight: 800;
            transition: .2s ease;
        }

        .admin-link:hover {
            background: rgba(255, 255, 255, .08);
            color: white;
            transform: translateX(4px);
        }

        .admin-link.active {
            color: white;
            background: linear-gradient(135deg, #06b6d4, #2563eb, #7c3aed);
            box-shadow: 0 14px 30px rgba(37, 99, 235, .22);
        }

        .admin-overlay {
            position: fixed;
            inset: 0;
            z-index: 50;
            background: rgba(2, 6, 23, .55);
            backdrop-filter: blur(6px);
            display: none;
        }

        .admin-overlay.show { display: block; }

        .gradient-text {
            background: linear-gradient(135deg, #67e8f9, #93c5fd, #c4b5fd);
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
            background: rgba(15, 23, 42, .96);
            border: 1px solid rgba(255, 255, 255, .12);
            box-shadow: 0 24px 70px rgba(0, 0, 0, .35);
            border-radius: 28px;
        }

        @media (min-width: 1024px) {
            .admin-sidebar { transform: translateX(0); }
            .admin-shell {
                margin-left: 300px;
                width: calc(100% - 300px);
            }
            .admin-toggle { display: none; }
        }
    </style>

    @stack('styles')
</head>
<body>
@php
    $adminUser = auth()->user();
    $adminName = $adminUser->nama ?? $adminUser->name ?? 'Admin';
    $adminInitial = strtoupper(substr($adminName, 0, 1));
    $adminRole = ucfirst($adminUser->role ?? 'admin');
    $adminPhoto = $adminUser?->foto_url;
    $pendingBorrowCount = \App\Models\Peminjaman::where('status_peminjaman', 'menunggu')->count();
    $pendingReturnCount = \App\Models\Peminjaman::where('status_pengembalian', 'menunggu')->count();
    $newMessageCount = class_exists(\App\Models\ContactMessage::class)
        ? \App\Models\ContactMessage::where('status', 'baru')->count()
        : 0;
    $adminNotifTotal = $pendingBorrowCount + $pendingReturnCount + $newMessageCount;
@endphp

<div id="adminOverlay" class="admin-overlay" onclick="toggleAdminSidebar()"></div>

<aside id="adminSidebar" class="admin-sidebar p-6 flex flex-col">
    <div class="flex-shrink-0 flex items-center gap-4 mb-6">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-cyan-400 via-blue-500 to-violet-600 flex items-center justify-center text-2xl shadow-xl">
            <i class="fa-solid fa-book-open-reader"></i>
        </div>
        <div>
            <h1 class="text-2xl font-black leading-tight">Aurarevra</h1>
            <p class="text-sm text-slate-400 font-semibold">Admin Library</p>
        </div>
    </div>

    <nav class="space-y-2 flex-1 min-h-0 overflow-y-auto pr-1">
        <a href="{{ route('admin.dashboard') }}" class="admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house w-5 text-cyan-300"></i>
            Dashboard
        </a>
        <a href="{{ route('admin.buku') }}" class="admin-link {{ request()->routeIs('admin.buku') ? 'active' : '' }}">
            <i class="fa-solid fa-book w-5 text-blue-300"></i>
            Data Buku
        </a>
        <a href="{{ route('admin.user') }}" class="admin-link {{ request()->routeIs('admin.user') ? 'active' : '' }}">
            <i class="fa-solid fa-users w-5 text-violet-300"></i>
            Data User
        </a>
        <a href="{{ route('admin.denda') }}" class="admin-link {{ request()->routeIs('admin.denda*') ? 'active' : '' }}">
            <i class="fa-solid fa-money-bill-wave w-5 text-red-300"></i>
            Denda
        </a>
        <a href="{{ route('admin.riwayat') }}" class="admin-link {{ request()->routeIs('admin.riwayat') ? 'active' : '' }}">
            <i class="fa-solid fa-clock-rotate-left w-5 text-amber-300"></i>
            Riwayat
        </a>
        <a href="{{ route('admin.laporan') }}" class="admin-link {{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-line w-5 text-pink-300"></i>
            Laporan
        </a>
        <a href="{{ route('admin.pesan') }}" class="admin-link {{ request()->routeIs('admin.pesan') ? 'active' : '' }}">
            <i class="fa-solid fa-comments w-5 text-sky-300"></i>
            Pesan
        </a>
        <a href="{{ route('admin.peraturan') }}" class="admin-link {{ request()->routeIs('admin.peraturan') ? 'active' : '' }}">
            <i class="fa-solid fa-scale-balanced w-5 text-lime-300"></i>
            Peraturan
        </a>
    </nav>

    <div class="flex-shrink-0 mt-5 pt-5 border-t border-white/10">
        <a href="{{ route('profile.edit') }}" class="rounded-2xl bg-white/10 border border-white/10 p-3 flex items-center gap-3 mb-4 hover:bg-white/15 transition {{ request()->routeIs('profile.*') ? 'ring-2 ring-cyan-300/70' : '' }}">
            @if($adminPhoto)
                <img src="{{ $adminPhoto }}" alt="{{ $adminName }}" class="w-11 h-11 rounded-xl object-cover bg-slate-900">
            @else
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-cyan-400 to-violet-600 flex items-center justify-center font-black">
                    {{ $adminInitial }}
                </div>
            @endif
            <p class="font-black">Profil</p>
        </a>

        <form id="adminLogoutForm" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
        <button type="button" onclick="openAdminModal('adminLogoutModal')" class="w-full rounded-2xl border border-red-400/30 bg-red-500/10 px-4 py-3 text-red-200 font-black hover:bg-red-500 hover:text-white transition">
            <i class="fa-solid fa-right-from-bracket mr-2"></i>
            Logout
        </button>
    </div>
</aside>

<div class="admin-shell min-h-screen">
    <header class="px-5 md:px-8 py-6 flex items-center justify-between gap-4">
        <button type="button" onclick="toggleAdminSidebar()" class="admin-toggle aurora-panel w-14 h-14 rounded-2xl text-xl hover:bg-white/10 transition">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="min-w-0">
            <p class="text-sm font-black uppercase tracking-[.18em] text-cyan-300">Aurarevra Admin</p>
            <h1 class="text-2xl md:text-3xl font-black truncate">@yield('page_title', 'Dashboard')</h1>
        </div>

        <div class="hidden sm:flex items-center gap-3">
            <details class="relative">
                <summary class="aurora-panel cursor-pointer h-14 w-14 rounded-2xl flex items-center justify-center text-xl hover:bg-white/10 transition relative">
                    <i class="fa-solid fa-bell"></i>
                    @if($adminNotifTotal > 0)
                        <span class="absolute -right-1 -top-1 min-w-6 h-6 rounded-full bg-red-500 px-1 text-xs font-black flex items-center justify-center">{{ $adminNotifTotal }}</span>
                    @endif
                </summary>
                <div class="absolute right-0 mt-3 w-80 aurora-panel rounded-[24px] p-4 z-50">
                    <h3 class="font-black text-lg">Notifikasi</h3>
                    <div class="mt-3 space-y-2 text-sm">
                        <a href="{{ route('admin.laporan') }}" class="block rounded-2xl bg-white/10 border border-white/10 p-3 hover:bg-white/15 transition">
                            <span class="font-black text-amber-200">{{ $pendingBorrowCount }}</span>
                            <span class="text-slate-200 font-bold">pengajuan peminjaman menunggu.</span>
                        </a>
                        <a href="{{ route('admin.laporan') }}" class="block rounded-2xl bg-white/10 border border-white/10 p-3 hover:bg-white/15 transition">
                            <span class="font-black text-blue-200">{{ $pendingReturnCount }}</span>
                            <span class="text-slate-200 font-bold">pengajuan pengembalian menunggu.</span>
                        </a>
                        <a href="{{ route('admin.pesan') }}" class="block rounded-2xl bg-white/10 border border-white/10 p-3 hover:bg-white/15 transition">
                            <span class="font-black text-cyan-200">{{ $newMessageCount }}</span>
                            <span class="text-slate-200 font-bold">pesan kontak baru.</span>
                        </a>
                    </div>
                </div>
            </details>

            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 aurora-panel rounded-2xl px-4 py-3 hover:bg-white/10 transition {{ request()->routeIs('profile.*') ? 'ring-2 ring-cyan-300/70' : '' }}">
            @if($adminPhoto)
                <img src="{{ $adminPhoto }}" alt="{{ $adminName }}" class="w-10 h-10 rounded-xl object-cover bg-slate-900">
            @else
                <div class="w-10 h-10 rounded-xl bg-white text-slate-950 flex items-center justify-center font-black">
                    {{ $adminInitial }}
                </div>
            @endif
            <div>
                <p class="text-sm font-black">{{ $adminName }}</p>
                <p class="text-xs font-bold text-slate-300">{{ $adminRole }}</p>
            </div>
            </a>
        </div>
    </header>

    <main class="px-5 md:px-8 pb-12">
        @if(session('success'))
            <div class="aurora-panel mb-6 rounded-2xl p-4 text-emerald-200 font-bold flex items-center gap-3">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="aurora-panel mb-6 rounded-2xl p-4 text-red-200 font-bold flex items-center gap-3">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>

<div id="adminLogoutModal" class="modal-shell" aria-hidden="true">
    <div class="modal-card p-6 relative">
        <button type="button" onclick="closeAdminModal('adminLogoutModal')" class="absolute right-5 top-5 h-10 w-10 rounded-2xl bg-white/10 text-white hover:bg-white/15 transition">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div class="pr-12">
            <div class="h-14 w-14 rounded-2xl bg-red-500/15 text-red-200 flex items-center justify-center text-2xl">
                <i class="fa-solid fa-right-from-bracket"></i>
            </div>
            <h3 class="mt-5 text-2xl font-black">Keluar dari Aurarevra?</h3>
            <p class="mt-2 text-slate-300 font-semibold">Sesi admin akan ditutup dan kamu kembali ke halaman login.</p>
        </div>
        <div class="mt-6 grid grid-cols-2 gap-3">
            <button type="button" onclick="closeAdminModal('adminLogoutModal')" class="rounded-2xl bg-white/10 border border-white/10 px-4 py-3 font-black hover:bg-white/15 transition">
                Batal
            </button>
            <button type="button" onclick="document.getElementById('adminLogoutForm').submit()" class="rounded-2xl bg-red-500 px-4 py-3 font-black text-white hover:bg-red-600 transition">
                Logout
            </button>
        </div>
    </div>
</div>

<script>
    function toggleAdminSidebar() {
        document.getElementById('adminSidebar').classList.toggle('open');
        document.getElementById('adminOverlay').classList.toggle('show');
    }

    function openAdminModal(id) {
        document.getElementById(id)?.classList.add('show');
    }

    function closeAdminModal(id) {
        document.getElementById(id)?.classList.remove('show');
    }
</script>

@stack('scripts')
</body>
</html>
