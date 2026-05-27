@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
@php
    $userName = auth()->user()->nama ?? 'Member';
@endphp

<section class="grid grid-cols-1 xl:grid-cols-[1.45fr_.8fr] gap-6">
    <div class="aurora-card rounded-[28px] p-7 md:p-9 overflow-hidden relative">
        <div class="relative z-10 max-w-2xl">
            <p class="text-sm font-black uppercase tracking-[.18em] text-cyan-700">Selamat datang</p>
            <h2 class="mt-3 text-4xl md:text-5xl font-black text-slate-950 leading-tight">
                Halo, {{ $userName }}
            </h2>
            <p class="mt-4 text-slate-600 font-semibold leading-relaxed">
                Pantau pinjaman, simpan buku favorit, dan lanjutkan jelajah katalog dari satu halaman yang rapi.
            </p>

            <form action="{{ route('katalog.buku') }}" method="GET" class="mt-7 flex flex-col sm:flex-row gap-3">
                <input
                    type="search"
                    name="q"
                    placeholder="Cari judul, penulis, atau penerbit..."
                    class="min-w-0 flex-1 rounded-2xl bg-white border border-slate-200 px-5 py-3 font-bold text-slate-700 outline-none focus:border-cyan-400"
                >
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-cyan-600 px-5 py-3 text-white font-black hover:bg-cyan-700 transition">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Cari
                </button>
            </form>

            <div class="mt-4 flex flex-wrap gap-3">
                <a href="{{ route('katalog.buku') }}" class="inline-flex items-center gap-2 rounded-2xl bg-slate-950 px-5 py-3 text-white font-black hover:bg-cyan-700 transition">
                    <i class="fa-solid fa-book-open"></i>
                    Buka Katalog
                </a>
                <a href="{{ route('riwayat') }}" class="inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-slate-800 font-black border border-slate-200 hover:border-cyan-300 transition">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    Cek Riwayat
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div class="aurora-card rounded-[24px] p-5">
            <div class="w-12 h-12 rounded-2xl bg-cyan-100 text-cyan-700 flex items-center justify-center text-xl">
                <i class="fa-solid fa-book-bookmark"></i>
            </div>
            <p class="mt-5 text-3xl font-black text-slate-900">{{ $totalKoleksi }}</p>
            <p class="text-sm font-bold text-slate-500">Favorit</p>
        </div>

        <div class="aurora-card rounded-[24px] p-5">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl">
                <i class="fa-solid fa-book-reader"></i>
            </div>
            <p class="mt-5 text-3xl font-black text-slate-900">{{ $pinjamanSaya->count() }}</p>
            <p class="text-sm font-bold text-slate-500">Dipinjam</p>
        </div>

        <div class="aurora-card rounded-[24px] p-5">
            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
            <p class="mt-5 text-3xl font-black text-slate-900">{{ $menungguKonfirmasi }}</p>
            <p class="text-sm font-bold text-slate-500">Menunggu</p>
        </div>

        <div class="aurora-card rounded-[24px] p-5">
            <div class="w-12 h-12 rounded-2xl bg-violet-100 text-violet-700 flex items-center justify-center text-xl">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <p class="mt-5 text-3xl font-black text-slate-900">{{ $totalRiwayat }}</p>
            <p class="text-sm font-bold text-slate-500">Riwayat</p>
        </div>
    </div>
</section>

<section class="grid grid-cols-1 xl:grid-cols-[1fr_.8fr] gap-6 mt-6">
    <div class="aurora-card rounded-[28px] p-6">
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h3 class="text-2xl font-black text-slate-900">Buku Terbaru</h3>
                <p class="text-sm font-semibold text-slate-500">Pilihan terbaru di katalog Aurarevra</p>
            </div>
            <a href="{{ route('katalog.buku') }}" class="text-sm font-black text-cyan-700">Lihat semua</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($bukuTerbaru as $book)
                <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
                    <img src="{{ $book->cover_url }}" alt="{{ $book->judul }}" class="w-full h-44 object-contain bg-slate-50 p-2">
                    <div class="p-4">
                        <h4 class="font-black text-slate-900 leading-tight">{{ $book->judul }}</h4>
                        <p class="text-sm font-bold text-slate-500 mt-1">{{ $book->penulis }}</p>
                        <div class="mt-4 flex items-center justify-between text-xs font-black">
                            <span class="text-cyan-700">Stok {{ $book->stok }}</span>
                            <span class="text-amber-600">{{ number_format($book->rating_rata_rata, 1) }}/5</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="sm:col-span-2 lg:col-span-3 rounded-2xl border border-dashed border-slate-200 bg-white p-8 text-center text-slate-500 font-bold">
                    Belum ada buku di katalog.
                </div>
            @endforelse
        </div>
    </div>

    <div class="aurora-card rounded-[28px] p-6">
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h3 class="text-2xl font-black text-slate-900">Pinjaman Aktif</h3>
                <p class="text-sm font-semibold text-slate-500">Buku yang sedang kamu pegang</p>
            </div>
            <a href="{{ route('riwayat') }}" class="text-sm font-black text-cyan-700">Detail</a>
        </div>

        <div class="space-y-3">
            @forelse($pinjamanSaya as $pinjam)
                <div class="bg-white rounded-2xl border border-slate-100 p-4 flex items-center gap-4">
                    <img src="{{ $pinjam->buku?->cover_url }}" alt="{{ $pinjam->buku?->judul }}" class="w-14 h-20 rounded-xl object-contain bg-slate-100 p-1">
                    <div class="min-w-0">
                        <h4 class="font-black text-slate-900 truncate">{{ $pinjam->buku->judul ?? 'Buku dihapus' }}</h4>
                        <p class="text-sm font-semibold text-slate-500">
                            Sejak {{ optional($pinjam->tgl_peminjaman)->format('d M Y') }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-200 bg-white p-8 text-center">
                    <i class="fa-solid fa-book-open text-3xl text-cyan-500"></i>
                    <p class="mt-4 font-bold text-slate-500">Belum ada pinjaman aktif.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
