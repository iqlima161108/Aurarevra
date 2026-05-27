<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aurarevra') - Aurarevra</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            min-height: 100vh;
            overflow-x: hidden;
            background:
                radial-gradient(circle at top left, rgba(125, 211, 252, .35), transparent 30%),
                radial-gradient(circle at bottom right, rgba(249, 168, 212, .32), transparent 30%),
                #f8fafc;
        }

        .aurora-card {
            background: rgba(255, 255, 255, .76);
            border: 1px solid rgba(255, 255, 255, .85);
            box-shadow: 0 16px 45px rgba(15, 23, 42, .08);
            backdrop-filter: blur(18px);
        }

        .gradient-text {
            background: linear-gradient(135deg, #0891b2, #2563eb, #9333ea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 300px;
            height: 100vh;
            max-height: 100vh;
            overflow: hidden;
            overscroll-behavior: contain;
            background: rgba(15, 23, 42, .97);
            border-right: 1px solid rgba(255, 255, 255, .08);
            color: white;
            z-index: 60;
            transform: translateX(-100%);
            transition: transform .3s ease;
            scrollbar-width: thin;
            scrollbar-color: rgba(125, 211, 252, .45) rgba(255, 255, 255, .06);
        }

        .sidebar::-webkit-scrollbar { width: 8px; }
        .sidebar::-webkit-scrollbar-track { background: rgba(255, 255, 255, .06); }
        .sidebar::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #22d3ee, #6366f1);
            border-radius: 999px;
        }

        .sidebar.open { transform: translateX(0); }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 16px;
            border-radius: 16px;
            color: #cbd5e1;
            font-weight: 800;
            transition: .2s ease;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, .08);
            color: white;
            transform: translateX(4px);
        }

        .sidebar-link.active {
            color: white;
            background: linear-gradient(135deg, #0891b2, #2563eb, #9333ea);
            box-shadow: 0 14px 30px rgba(37, 99, 235, .24);
        }

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            z-index: 50;
            background: rgba(15, 23, 42, .35);
            backdrop-filter: blur(6px);
            display: none;
        }

        .sidebar-overlay.show { display: block; }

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

        .modal-card {
            width: min(100%, 480px);
            background:
                linear-gradient(135deg, rgba(255,255,255,.94), rgba(240,249,255,.90)),
                white;
            border: 1px solid rgba(255, 255, 255, .9);
            box-shadow: 0 24px 70px rgba(15, 23, 42, .22);
            border-radius: 28px;
        }

        @media (min-width: 1024px) {
            .sidebar { transform: translateX(0); }
            .page-shell {
                margin-left: 300px;
                width: calc(100% - 300px);
            }
            .desktop-sidebar-toggle { display: none; }
        }
    </style>

    @stack('styles')
</head>
<body>
    @php
        $currentUser = auth()->user();
        $userName = $currentUser->nama ?? $currentUser->name ?? 'Guest';
        $initial = strtoupper(substr($userName, 0, 1));
        $userPhoto = $currentUser?->foto_url;
        $userApprovalAlerts = collect();

        if ($currentUser?->role === 'user') {
            $userApprovalAlerts = \App\Models\Peminjaman::with('buku')
                ->where('user_id', $currentUser->id)
                ->where(function ($query) {
                    $query->where('status_peminjaman', 'dipinjam')
                        ->orWhere('status_pengembalian', 'diterima');
                })
                ->latest('id_pinjam')
                ->take(5)
                ->get()
                ->map(function ($item) {
                    $returned = $item->status_pengembalian === 'diterima';

                    return [
                        'key' => 'loan-' . $item->id_pinjam . '-' . ($returned ? 'returned' : 'approved'),
                        'title' => $returned ? 'Pengembalian Disetujui' : 'Peminjaman Disetujui',
                        'message' => $returned
                            ? 'Pengembalian buku "' . ($item->buku->judul ?? 'Buku') . '" sudah dikonfirmasi admin/petugas.'
                            : 'Peminjaman buku "' . ($item->buku->judul ?? 'Buku') . '" sudah disetujui. Struk dan akses baca sudah tersedia.',
                    ];
                })
                ->values();
        }
    @endphp

    <div id="sidebarOverlay" class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <aside id="userSidebar" class="sidebar p-6 flex flex-col">
        <div class="flex-shrink-0 flex items-center gap-4 mb-6">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-cyan-500 via-blue-600 to-violet-600 flex items-center justify-center text-white text-2xl font-black shadow-xl">
                A
            </div>

            <div>
                <h1 class="text-2xl font-black leading-tight">Aurarevra</h1>
                <p class="text-slate-400 text-sm font-semibold">Digital Library</p>
            </div>
        </div>

        <nav class="space-y-2 flex-1 min-h-0 overflow-y-auto pr-1">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-house text-cyan-300 w-5"></i>
                Dashboard
            </a>

            <a href="{{ route('katalog.buku') }}" class="sidebar-link {{ request()->routeIs('katalog.buku') ? 'active' : '' }}">
                <i class="fa-solid fa-book-open text-blue-300 w-5"></i>
                Katalog
            </a>

            <a href="{{ route('koleksi.index') }}" class="sidebar-link {{ request()->routeIs('koleksi.*') ? 'active' : '' }}">
                <i class="fa-solid fa-heart text-pink-300 w-5"></i>
                Favorit
            </a>

            <a href="{{ route('riwayat') }}" class="sidebar-link {{ request()->routeIs('riwayat') ? 'active' : '' }}">
                <i class="fa-solid fa-clock-rotate-left text-amber-300 w-5"></i>
                Riwayat
            </a>

            <a href="{{ route('tentang') }}" class="sidebar-link {{ request()->routeIs('tentang') ? 'active' : '' }}">
                <i class="fa-solid fa-circle-info text-sky-300 w-5"></i>
                Tentang
            </a>

            <a href="{{ route('kontak') }}" class="sidebar-link {{ request()->routeIs('kontak') ? 'active' : '' }}">
                <i class="fa-solid fa-headset text-green-300 w-5"></i>
                Kontak
            </a>
        </nav>

        <div class="flex-shrink-0 mt-5 pt-5 border-t border-white/10">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 p-3 rounded-2xl bg-white/5 border border-white/10 mb-4 hover:bg-white/10 transition {{ request()->routeIs('profile.*') ? 'ring-2 ring-cyan-300/70' : '' }}">
                @if($userPhoto)
                    <img src="{{ $userPhoto }}" alt="{{ $userName }}" class="w-11 h-11 rounded-xl object-cover bg-slate-900">
                @else
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-cyan-500 to-violet-600 flex items-center justify-center text-white font-black">
                        {{ $initial }}
                    </div>
                @endif

                <p class="font-black text-white">Profil</p>
            </a>

            @auth
                <form id="userLogoutForm" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
                <button type="button" onclick="openAuroraModal('logoutModal')" class="w-full flex items-center justify-center gap-2 rounded-2xl bg-red-500/10 border border-red-400/30 px-4 py-3.5 text-red-200 font-black hover:bg-red-500 hover:text-white transition">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </button>
            @endauth
        </div>
    </aside>

    <div class="page-shell min-h-screen">
        <header class="px-5 md:px-8 py-6 flex items-center justify-between gap-4">
            <button type="button" onclick="toggleSidebar()" class="desktop-sidebar-toggle aurora-card w-14 h-14 rounded-2xl text-slate-800 text-xl hover:scale-105 transition">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="min-w-0">
                <p class="text-sm font-black uppercase tracking-[.18em] text-cyan-700">Aurarevra</p>
                <h1 class="text-2xl md:text-3xl font-black text-slate-900 truncate">@yield('page_title', 'Dashboard')</h1>
            </div>

            <a href="{{ route('profile.edit') }}" class="aurora-card hidden sm:flex items-center gap-3 rounded-2xl px-4 py-3 hover:bg-white transition {{ request()->routeIs('profile.*') ? 'ring-2 ring-cyan-300/70' : '' }}">
                @if($userPhoto)
                    <img src="{{ $userPhoto }}" alt="{{ $userName }}" class="w-10 h-10 rounded-xl object-cover bg-slate-900">
                @else
                    <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center font-black">
                        {{ $initial }}
                    </div>
                @endif
                <div>
                    <p class="text-sm font-black text-slate-800">{{ $userName }}</p>
                    <p class="text-xs font-bold text-slate-500">Member</p>
                </div>
            </a>
        </header>

        <main class="px-5 md:px-8 pb-12">
            @if(session('success'))
                <div class="aurora-card mb-6 rounded-2xl p-4 text-emerald-700 font-bold flex items-center gap-3">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="aurora-card mb-6 rounded-2xl p-4 text-red-700 font-bold flex items-center gap-3">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <div id="logoutModal" class="modal-shell" aria-hidden="true">
        <div class="modal-card p-6 relative">
            <button type="button" onclick="closeAuroraModal('logoutModal')" class="absolute right-5 top-5 h-10 w-10 rounded-2xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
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
                <button type="button" onclick="closeAuroraModal('logoutModal')" class="rounded-2xl bg-white border border-slate-200 px-4 py-3 font-black text-slate-700 hover:border-cyan-300 transition">
                    Batal
                </button>
                <button type="button" onclick="document.getElementById('userLogoutForm').submit()" class="rounded-2xl bg-slate-950 px-4 py-3 font-black text-white hover:bg-red-600 transition">
                    Logout
                </button>
            </div>
        </div>
    </div>

    <div id="readingRequiredModal" class="modal-shell" aria-hidden="true">
        <div class="modal-card p-6 relative">
            <button type="button" onclick="closeAuroraModal('readingRequiredModal')" class="absolute right-5 top-5 h-10 w-10 rounded-2xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="pr-12">
                <div class="h-14 w-14 rounded-2xl bg-cyan-100 text-cyan-700 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-book-open-reader"></i>
                </div>
                <h3 class="mt-5 text-2xl font-black text-slate-950">Pinjam dulu bukunya</h3>
                <p class="mt-2 text-slate-600 font-semibold">
                    {{ session('reading_required', 'Pinjam terlebih dahulu agar bisa membaca buku ini.') }}
                </p>
            </div>
            <button type="button" onclick="closeAuroraModal('readingRequiredModal')" class="mt-6 w-full rounded-2xl bg-slate-950 px-4 py-3 font-black text-white hover:bg-cyan-700 transition">
                OK
            </button>
        </div>
    </div>

    <div id="userApprovalModal" class="modal-shell" aria-hidden="true">
        <div class="modal-card p-6 relative">
            <button type="button" onclick="closeUserApprovalModal()" class="absolute right-5 top-5 h-10 w-10 rounded-2xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="pr-12">
                <div class="h-14 w-14 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <h3 id="userApprovalTitle" class="mt-5 text-2xl font-black text-slate-950">Konfirmasi berhasil</h3>
                <p id="userApprovalMessage" class="mt-2 text-slate-600 font-semibold"></p>
            </div>
            <button type="button" onclick="closeUserApprovalModal()" class="mt-6 w-full rounded-2xl bg-slate-950 px-4 py-3 font-black text-white hover:bg-emerald-600 transition">
                OK
            </button>
        </div>
    </div>

    <script>
        let currentUserApprovalKey = null;

        function toggleSidebar() {
            document.getElementById('userSidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }

        function openAuroraModal(id) {
            document.getElementById(id)?.classList.add('show');
        }

        function closeAuroraModal(id) {
            document.getElementById(id)?.classList.remove('show');
        }

        function showUserApprovalAlert(alert) {
            currentUserApprovalKey = alert.key;
            document.getElementById('userApprovalTitle').textContent = alert.title;
            document.getElementById('userApprovalMessage').textContent = alert.message;
            openAuroraModal('userApprovalModal');
        }

        function closeUserApprovalModal() {
            if (currentUserApprovalKey) {
                localStorage.setItem('aurarevra:user-alert:' + currentUserApprovalKey, 'seen');
            }
            closeAuroraModal('userApprovalModal');
        }

        document.addEventListener('DOMContentLoaded', () => {
            @if(session('reading_required'))
                openAuroraModal('readingRequiredModal');
                return;
            @endif

            const approvalAlerts = @json($userApprovalAlerts);
            const nextAlert = approvalAlerts.find((alert) => !localStorage.getItem('aurarevra:user-alert:' + alert.key));

            if (nextAlert) {
                showUserApprovalAlert(nextAlert);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
