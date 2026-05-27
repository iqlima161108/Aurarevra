@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')
@section('page_title', 'Dashboard Petugas')

@section('content')
@php
    $petugasName = auth()->user()->nama ?? 'Petugas';
@endphp

<section class="petugas-panel rounded-[28px] p-6 md:p-8 mb-6">
    <div class="flex flex-col xl:flex-row xl:items-end xl:justify-between gap-6">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-emerald-200">Sirkulasi harian</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black">
                Halo, <span class="gradient-text">{{ $petugasName }}</span>
            </h2>
            <p class="mt-3 max-w-3xl text-emerald-50/75 font-semibold">
                Bantu admin memantau pengajuan, stok buku, dan pengembalian yang perlu dikonfirmasi.
            </p>
        </div>
        <a href="{{ route('petugas.laporan') }}" class="rounded-2xl bg-emerald-500 px-5 py-3 font-black hover:bg-emerald-600 transition">
            <i class="fa-solid fa-check-double mr-2"></i>
            Buka Laporan
        </a>
    </div>
</section>

<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <div class="petugas-panel rounded-[24px] p-5">
        <div class="w-12 h-12 rounded-2xl bg-emerald-400/15 text-emerald-100 flex items-center justify-center text-xl">
            <i class="fa-solid fa-book-reader"></i>
        </div>
        <p class="mt-5 text-4xl font-black">{{ $totalPinjam }}</p>
        <p class="text-sm font-bold text-emerald-50/70">Sedang dipinjam</p>
    </div>
    <div class="petugas-panel rounded-[24px] p-5">
        <div class="w-12 h-12 rounded-2xl bg-cyan-400/15 text-cyan-100 flex items-center justify-center text-xl">
            <i class="fa-solid fa-calendar-day"></i>
        </div>
        <p class="mt-5 text-4xl font-black">{{ $transaksiHariIni }}</p>
        <p class="text-sm font-bold text-emerald-50/70">Transaksi hari ini</p>
    </div>
    <div class="petugas-panel rounded-[24px] p-5">
        <div class="w-12 h-12 rounded-2xl bg-amber-400/15 text-amber-100 flex items-center justify-center text-xl">
            <i class="fa-solid fa-hourglass-half"></i>
        </div>
        <p class="mt-5 text-4xl font-black">{{ $menungguPinjam + $menungguKembali }}</p>
        <p class="text-sm font-bold text-emerald-50/70">Menunggu</p>
    </div>
    <div class="petugas-panel rounded-[24px] p-5">
        <div class="w-12 h-12 rounded-2xl bg-blue-400/15 text-blue-100 flex items-center justify-center text-xl">
            <i class="fa-solid fa-book"></i>
        </div>
        <p class="mt-5 text-4xl font-black">{{ $totalBuku }}</p>
        <p class="text-sm font-bold text-emerald-50/70">Data buku</p>
    </div>
</section>

<section class="petugas-panel rounded-[28px] p-6 overflow-hidden">
    <div class="flex items-center justify-between gap-4 mb-6">
        <div>
            <h3 class="text-2xl font-black">Peminjaman Aktif</h3>
            <p class="text-sm text-emerald-50/60 font-semibold">Buku yang sedang berada di user.</p>
        </div>
        <a href="{{ route('petugas.laporan') }}" class="text-sm font-black text-emerald-100">Lihat semua</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[780px] text-left">
            <thead>
                <tr class="border-b border-white/10 text-xs uppercase tracking-[.18em] text-emerald-50/50">
                    <th class="p-4">Peminjam</th>
                    <th class="p-4">Buku</th>
                    <th class="p-4">Tanggal Pinjam</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($peminjamanAktif as $p)
                    <tr class="hover:bg-white/5 transition">
                        <td class="p-4 font-black">{{ $p->user->nama ?? 'User dihapus' }}</td>
                        <td class="p-4">
                            <p class="font-black">{{ $p->buku->judul ?? 'Buku dihapus' }}</p>
                            <p class="text-sm text-emerald-50/50">{{ $p->buku->penulis ?? '-' }}</p>
                        </td>
                        <td class="p-4 font-bold">{{ optional($p->tgl_peminjaman)->format('d M Y') }}</td>
                        <td class="p-4">
                            <span class="rounded-full bg-cyan-400/15 text-cyan-100 px-3 py-1 text-xs font-black">Dipinjam</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-12 text-center text-emerald-50/55 font-bold">Belum ada peminjaman aktif.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
