@php
    $sidebarUser = auth()->user();
    $sidebarName = $sidebarUser->nama ?? $sidebarUser->name ?? 'Guest';
    $sidebarInitial = strtoupper(substr($sidebarName, 0, 1));
    $sidebarPhoto = $sidebarUser?->foto_url;
@endphp

<div id="overlay" class="overlay" onclick="toggleSidebar()"></div>

<aside id="sidebar" class="sidebar">
    <div class="flex items-center gap-4 mb-8">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-cyan-500 via-blue-600 to-violet-600 flex items-center justify-center text-white text-2xl font-black shadow-xl">
            A
        </div>
        <div>
            <h1 class="text-white text-2xl font-black">Aurarevra</h1>
            <p class="text-slate-400 text-sm font-semibold">Digital Library</p>
        </div>
    </div>

    <nav class="space-y-2 flex-1 min-h-0">
        <a href="{{ route('dashboard') }}" class="sidebar-link">Dashboard</a>
        <a href="{{ route('katalog.buku') }}" class="sidebar-link">Katalog</a>
        <a href="{{ route('koleksi.index') }}" class="sidebar-link">Favorit</a>
        <a href="{{ route('riwayat') }}" class="sidebar-link">Riwayat</a>
        <a href="{{ route('tentang') }}" class="sidebar-link">Tentang</a>
        <a href="{{ route('kontak') }}" class="sidebar-link">Kontak</a>
    </nav>

    <div class="mt-5 pt-5 border-t border-white/10">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 p-3 rounded-2xl bg-white/5 border border-white/10 mb-4 hover:bg-white/10 transition">
            @if($sidebarPhoto)
                <img src="{{ $sidebarPhoto }}" alt="{{ $sidebarName }}" class="w-11 h-11 rounded-xl object-cover bg-slate-900">
            @else
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-cyan-500 to-violet-600 flex items-center justify-center text-white font-black">
                    {{ $sidebarInitial }}
                </div>
            @endif
            <p class="font-black text-white">Profil</p>
        </a>

        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-3 rounded-2xl bg-red-500/15 border border-red-400/30 text-red-100 font-black hover:bg-red-500 hover:text-white transition">
                    Logout
                </button>
            </form>
        @endauth
    </div>
</aside>

<button onclick="toggleSidebar()" class="fixed top-6 left-6 z-[1000] w-14 h-14 bg-white shadow-xl rounded-2xl text-2xl hover:scale-105 transition">
    <span class="sr-only">Buka sidebar</span>
    <span aria-hidden="true">&#9776;</span>
</button>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('overlay').classList.toggle('show');
}
</script>

<style>
.sidebar{
    position: fixed;
    left: -320px;
    top: 0;
    width: 300px;
    height: 100vh;
    max-height: 100vh;
    overflow-y: auto;
    overscroll-behavior: contain;
    background: rgba(15,23,42,.97);
    backdrop-filter: blur(20px);
    z-index: 999;
    transition: .35s;
    padding: 30px;
    display: flex;
    flex-direction: column;
}

.sidebar.open{ left: 0; }

.sidebar-link{
    display: block;
    padding: 14px 18px;
    border-radius: 14px;
    color: #cbd5e1;
    font-weight: 800;
    text-decoration: none;
    transition: .25s;
}

.sidebar-link:hover{
    background: rgba(255,255,255,.08);
    color: white;
    transform: translateX(6px);
}

.overlay{
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.4);
    z-index: 998;
    opacity: 0;
    pointer-events: none;
    transition: .3s;
}

.overlay.show{
    opacity: 1;
    pointer-events: auto;
}
</style>
