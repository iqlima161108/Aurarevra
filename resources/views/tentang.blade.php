@extends('layouts.app')

@section('title', 'Tentang')
@section('page_title', 'Tentang Aurarevra')

@section('content')
<section class="aurora-card rounded-[28px] p-6 md:p-10 mb-6 overflow-hidden relative">
    <div class="relative z-10 max-w-3xl">
        <p class="text-sm font-black uppercase tracking-[.18em] text-cyan-700">Tentang kami</p>
        <h2 class="mt-3 text-4xl md:text-6xl font-black gradient-text leading-tight">Perpustakaan digital yang ringan dan nyaman</h2>
        <p class="mt-5 text-slate-600 font-semibold leading-relaxed">
            Aurarevra dibuat untuk membantu pengguna menemukan, menyimpan, meminjam, mengembalikan, dan mengulas buku dalam pengalaman yang lebih rapi. Setiap proses peminjaman tetap melewati konfirmasi admin agar stok buku tetap akurat.
        </p>
    </div>
    <div class="absolute -right-20 -bottom-24 w-80 h-80 rounded-full bg-cyan-300/30 blur-3xl"></div>
</section>

<section class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="aurora-card rounded-[24px] p-6">
        <div class="w-14 h-14 rounded-2xl bg-cyan-100 text-cyan-700 flex items-center justify-center text-2xl">
            <i class="fa-solid fa-book-open"></i>
        </div>
        <h3 class="mt-5 text-xl font-black text-slate-900">Katalog rapi</h3>
        <p class="mt-2 text-slate-600 font-semibold">Buku tampil dengan stok, rating, penulis, dan deskripsi singkat.</p>
    </div>

    <div class="aurora-card rounded-[24px] p-6">
        <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <h3 class="mt-5 text-xl font-black text-slate-900">Konfirmasi admin</h3>
        <p class="mt-2 text-slate-600 font-semibold">Pinjam dan pengembalian diproses admin supaya status dan stok tetap jelas.</p>
    </div>

    <div class="aurora-card rounded-[24px] p-6">
        <div class="w-14 h-14 rounded-2xl bg-yellow-100 text-yellow-700 flex items-center justify-center text-2xl">
            <i class="fa-solid fa-star"></i>
        </div>
        <h3 class="mt-5 text-xl font-black text-slate-900">Rating buku</h3>
        <p class="mt-2 text-slate-600 font-semibold">Pengguna bisa memberi nilai dan ulasan singkat untuk setiap buku.</p>
    </div>
</section>
@endsection
