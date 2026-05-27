@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')

@section('content')
@php
    $adminName = auth()->user()->nama ?? 'Admin';
    $statusLabel = function ($item) {
        if ($item->status_peminjaman === 'menunggu') return 'Menunggu pinjam';
        if ($item->status_pengembalian === 'menunggu') return 'Menunggu kembali';
        if ($item->status_peminjaman === 'dikembalikan') return 'Dikembalikan';
        if ($item->status_peminjaman === 'ditolak') return 'Ditolak';
        return 'Dipinjam';
    };
@endphp

<section class="aurora-panel rounded-[28px] p-6 md:p-8 mb-6 overflow-hidden relative">
    <div class="relative z-10 flex flex-col xl:flex-row xl:items-end xl:justify-between gap-6">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-cyan-300">Kontrol perpustakaan</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black">
                Halo, <span class="gradient-text">{{ $adminName }}</span>
            </h2>
            <p class="mt-3 max-w-3xl text-slate-300 font-semibold">
                Pantau stok, konfirmasi peminjaman, cek pengembalian, dan rawat data Aurarevra dari satu dashboard.
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.laporan') }}" class="rounded-2xl bg-cyan-500 px-5 py-3 font-black hover:bg-cyan-600 transition">
                <i class="fa-solid fa-check-double mr-2"></i>
                Konfirmasi
            </a>
            <a href="{{ route('admin.buku') }}" class="rounded-2xl bg-white/10 border border-white/10 px-5 py-3 font-black hover:bg-white/15 transition">
                <i class="fa-solid fa-book mr-2"></i>
                Cek Buku
            </a>
        </div>
    </div>
</section>

<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <div class="aurora-panel rounded-[24px] p-5">
        <div class="w-12 h-12 rounded-2xl bg-cyan-400/15 text-cyan-200 flex items-center justify-center text-xl">
            <i class="fa-solid fa-book"></i>
        </div>
        <p class="mt-5 text-4xl font-black">{{ $totalBuku }}</p>
        <p class="text-sm font-bold text-slate-300">Total buku</p>
    </div>

    <div class="aurora-panel rounded-[24px] p-5">
        <div class="w-12 h-12 rounded-2xl bg-violet-400/15 text-violet-200 flex items-center justify-center text-xl">
            <i class="fa-solid fa-users"></i>
        </div>
        <p class="mt-5 text-4xl font-black">{{ $totalUser }}</p>
        <p class="text-sm font-bold text-slate-300">Akun terdaftar</p>
    </div>

    <div class="aurora-panel rounded-[24px] p-5">
        <div class="w-12 h-12 rounded-2xl bg-emerald-400/15 text-emerald-200 flex items-center justify-center text-xl">
            <i class="fa-solid fa-book-reader"></i>
        </div>
        <p class="mt-5 text-4xl font-black">{{ $totalPinjam }}</p>
        <p class="text-sm font-bold text-slate-300">Sedang dipinjam</p>
    </div>

    <div class="aurora-panel rounded-[24px] p-5">
        <div class="w-12 h-12 rounded-2xl bg-amber-400/15 text-amber-200 flex items-center justify-center text-xl">
            <i class="fa-solid fa-hourglass-half"></i>
        </div>
        <p class="mt-5 text-4xl font-black">{{ $menungguPinjam + $menungguKembali }}</p>
        <p class="text-sm font-bold text-slate-300">Perlu konfirmasi</p>
    </div>
</section>

<section class="grid grid-cols-1 xl:grid-cols-[1.15fr_.85fr] gap-6">
    <div class="aurora-panel rounded-[28px] p-6 overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h3 class="text-2xl font-black">Aktivitas Terbaru</h3>
                <p class="text-sm text-slate-300 font-semibold">Pengajuan dan transaksi terbaru pengguna.</p>
            </div>
            <a href="{{ route('admin.laporan') }}" class="text-sm font-black text-cyan-200">Lihat semua</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left">
                <thead>
                    <tr class="border-b border-white/10 text-xs uppercase tracking-[.18em] text-slate-400">
                        <th class="p-4">User</th>
                        <th class="p-4">Buku</th>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($aktivitasTerbaru as $item)
                        <tr class="hover:bg-white/5 transition">
                            <td class="p-4 font-black">{{ $item->user->nama ?? 'User dihapus' }}</td>
                            <td class="p-4">
                                <p class="font-black">{{ $item->buku->judul ?? 'Buku dihapus' }}</p>
                                <p class="text-sm text-slate-400">{{ $item->buku->penulis ?? '-' }}</p>
                            </td>
                            <td class="p-4 font-bold">{{ optional($item->tgl_peminjaman)->format('d M Y') }}</td>
                            <td class="p-4">
                                <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-black">
                                    {{ $statusLabel($item) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-slate-400 font-bold">Belum ada aktivitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-6">
        <div class="aurora-panel rounded-[28px] p-6">
            <h3 class="text-2xl font-black">Ringkasan Konfirmasi</h3>
            <div class="mt-5 space-y-3">
                <div class="rounded-2xl bg-white/10 border border-white/10 p-4 flex items-center justify-between">
                    <span class="font-bold text-slate-300">Menunggu pinjam</span>
                    <span class="text-2xl font-black text-amber-200">{{ $menungguPinjam }}</span>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/10 p-4 flex items-center justify-between">
                    <span class="font-bold text-slate-300">Menunggu kembali</span>
                    <span class="text-2xl font-black text-blue-200">{{ $menungguKembali }}</span>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/10 p-4 flex items-center justify-between">
                    <span class="font-bold text-slate-300">Stok menipis</span>
                    <span class="text-2xl font-black text-red-200">{{ $stokMenipis }}</span>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/10 p-4 flex items-center justify-between">
                    <span class="font-bold text-slate-300">Sudah kembali</span>
                    <span class="text-2xl font-black text-emerald-200">{{ $totalKembali }}</span>
                </div>
            </div>
        </div>

        <div class="aurora-panel rounded-[28px] p-6">
            <h3 class="text-2xl font-black">Alur Stok</h3>
            <p class="mt-3 text-slate-300 font-semibold leading-relaxed">
                Stok buku turun saat peminjaman disetujui. Stok naik lagi setelah pengembalian diterima.
            </p>
            <a href="{{ route('admin.peraturan') }}" class="mt-5 inline-flex items-center gap-2 rounded-2xl bg-white/10 border border-white/10 px-4 py-3 font-black hover:bg-white/15 transition">
                <i class="fa-solid fa-scale-balanced"></i>
                Buka Peraturan
            </a>
        </div>
    </div>
</section>
@endsection
