@extends('layouts.app')

@section('title', 'Riwayat')
@section('page_title', 'Riwayat Peminjaman')

@push('styles')
<style>
    @media print {
        .sidebar, .sidebar-overlay, header, .no-print { display: none !important; }
        .page-shell { margin-left: 0 !important; width: 100% !important; }
        body { background: white !important; color: #0f172a !important; }
        main { padding: 0 !important; }
        .aurora-card { background: white !important; box-shadow: none !important; border: 1px solid #e5e7eb !important; }
    }
</style>
@endpush

@section('content')
@php
    $labelStatus = function ($item) {
        if ($item->status_peminjaman === 'menunggu') return 'Menunggu pinjam';
        if ($item->status_peminjaman === 'ditolak') return 'Peminjaman ditolak';
        if ($item->status_pengembalian === 'menunggu') return 'Menunggu pengembalian';
        if ($item->status_pengembalian === 'ditolak') return 'Pengembalian ditolak';
        if ($item->status_peminjaman === 'dikembalikan') return 'Dikembalikan';
        return 'Dipinjam';
    };

    $badgeStatus = function ($item) {
        if ($item->status_peminjaman === 'ditolak' || $item->status_pengembalian === 'ditolak') return 'bg-red-100 text-red-700';
        if ($item->status_peminjaman === 'dikembalikan') return 'bg-emerald-100 text-emerald-700';
        if ($item->status_peminjaman === 'menunggu' || $item->status_pengembalian === 'menunggu') return 'bg-amber-100 text-amber-700';
        return 'bg-cyan-100 text-cyan-700';
    };
@endphp

<section class="aurora-card rounded-[28px] p-6 md:p-8 mb-6">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-amber-700">Laporan aktivitas</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Riwayat Peminjaman</h2>
            <p class="mt-3 text-slate-600 font-semibold">Semua pengajuan peminjaman dan pengembalian kamu tersusun rapi di sini.</p>
        </div>

        <div class="no-print flex flex-wrap gap-3">
            <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-slate-950 px-5 py-3 text-white font-black hover:bg-cyan-700 transition">
                <i class="fa-solid fa-file-pdf"></i>
                Cetak PDF
            </button>
            <a href="{{ route('katalog.buku') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-white px-5 py-3 text-slate-800 font-black border border-slate-200 hover:border-cyan-300 transition">
                <i class="fa-solid fa-book-open"></i>
                Katalog
            </a>
        </div>
    </div>
</section>

<section class="grid grid-cols-1 xl:grid-cols-[.75fr_1.25fr] gap-6">
    <div class="aurora-card rounded-[28px] p-6 h-max">
        <h3 class="text-2xl font-black text-slate-900">Ringkasan</h3>
        <div class="mt-5 space-y-3">
            <div class="rounded-2xl bg-white p-4 border border-slate-100 flex items-center justify-between">
                <span class="font-bold text-slate-600">Total aktivitas</span>
                <span class="text-2xl font-black text-slate-900">{{ $riwayat->count() }}</span>
            </div>
            <div class="rounded-2xl bg-white p-4 border border-slate-100 flex items-center justify-between">
                <span class="font-bold text-slate-600">Sedang dipinjam</span>
                <span class="text-2xl font-black text-cyan-700">{{ $riwayat->where('status_peminjaman', 'dipinjam')->count() }}</span>
            </div>
            <div class="rounded-2xl bg-white p-4 border border-slate-100 flex items-center justify-between">
                <span class="font-bold text-slate-600">Dikembalikan</span>
                <span class="text-2xl font-black text-emerald-700">{{ $riwayat->where('status_peminjaman', 'dikembalikan')->count() }}</span>
            </div>
            <div class="rounded-2xl bg-white p-4 border border-slate-100 flex items-center justify-between">
                <span class="font-bold text-slate-600">Menunggu</span>
                <span class="text-2xl font-black text-amber-700">
                    {{ $riwayat->where('status_peminjaman', 'menunggu')->count() + $riwayat->where('status_pengembalian', 'menunggu')->count() }}
                </span>
            </div>
        </div>
    </div>

    <div class="space-y-4">
        @forelse($riwayat as $item)
            <article class="aurora-card rounded-[24px] p-5">
                <div class="flex flex-col lg:flex-row gap-5">
                    <img src="{{ $item->buku?->cover_url }}" alt="{{ $item->buku?->judul }}" class="w-full lg:w-28 h-52 lg:h-40 rounded-2xl object-contain bg-slate-100 p-2">

                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="rounded-full px-3 py-1 text-xs font-black {{ $badgeStatus($item) }}">
                                {{ $labelStatus($item) }}
                            </span>
                            <span class="rounded-full bg-white px-3 py-1 text-xs font-black text-slate-500 border border-slate-100">
                                ARV-{{ str_pad($item->id_pinjam, 5, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>

                        <h3 class="text-xl font-black text-slate-900">{{ $item->buku->judul ?? 'Buku dihapus' }}</h3>
                        <p class="text-sm font-bold text-cyan-700 mt-1">{{ $item->buku->penulis ?? '-' }}</p>

                        <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-3 text-sm">
                            <div class="rounded-2xl bg-white border border-slate-100 p-3">
                                <p class="text-xs font-black uppercase text-slate-400">Tanggal Pinjam</p>
                                <p class="font-black text-slate-800">{{ optional($item->tgl_peminjaman)->format('d M Y') }}</p>
                            </div>
                            <div class="rounded-2xl bg-white border border-slate-100 p-3">
                                <p class="text-xs font-black uppercase text-slate-400">Tanggal Kembali</p>
                                <p class="font-black text-slate-800">{{ optional($item->tgl_pengembalian)->format('d M Y') ?? '-' }}</p>
                            </div>
                            <div class="rounded-2xl bg-white border border-slate-100 p-3">
                                <p class="text-xs font-black uppercase text-slate-400">Diproses</p>
                                <p class="font-black text-slate-800">{{ $item->admin?->nama ?? 'Belum diproses' }}</p>
                            </div>
                        </div>

                        <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                            <div class="rounded-2xl bg-white border border-slate-100 p-3">
                                <p class="text-xs font-black uppercase text-slate-400">Dikembalikan</p>
                                <p class="font-black text-slate-800">{{ optional($item->tgl_dikembalikan)->format('d M Y') ?? '-' }}</p>
                            </div>
                            <div class="rounded-2xl bg-white border border-slate-100 p-3">
                                <p class="text-xs font-black uppercase text-slate-400">Denda</p>
                                <p class="font-black text-slate-800">
                                    Rp{{ number_format($item->denda_berjalan, 0, ',', '.') }}
                                    @if($item->denda_berjalan > 0)
                                        <span class="text-xs text-slate-500">({{ $item->status_denda }})</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        @if($item->catatan_admin)
                            <div class="mt-3 rounded-2xl bg-amber-50 border border-amber-100 p-3 text-sm font-bold text-amber-800">
                                {{ $item->catatan_admin }}
                            </div>
                        @endif
                    </div>

                    <div class="no-print lg:w-48 space-y-3">
                        @if(!in_array($item->status_peminjaman, ['menunggu', 'ditolak'], true))
                            <a href="{{ route('pinjaman.struk', $item) }}" class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-white border border-slate-200 px-4 py-3 text-sm font-black text-slate-800 hover:border-cyan-300 hover:text-cyan-700 transition">
                                <i class="fa-solid fa-receipt"></i>
                                Struk
                            </a>
                        @endif

                        @if($item->status_peminjaman === 'dipinjam' && $item->status_pengembalian !== 'menunggu')
                            <form action="{{ route('pinjaman.kembalikan', $item->id_pinjam) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full rounded-2xl bg-emerald-600 px-4 py-3 text-sm text-white font-black hover:bg-emerald-700 transition">
                                    Ajukan Kembali
                                </button>
                            </form>
                        @elseif($item->status_pengembalian === 'menunggu')
                            <div class="rounded-2xl bg-blue-50 px-4 py-3 text-center text-blue-700 text-sm font-black">
                                Menunggu Konfirmasi
                            </div>
                        @elseif($item->status_peminjaman === 'menunggu')
                            <div class="rounded-2xl bg-amber-50 px-4 py-3 text-center text-amber-700 text-sm font-black">
                                Menunggu Persetujuan
                            </div>
                        @elseif($item->status_peminjaman === 'ditolak')
                            <a href="{{ route('katalog.buku') }}" class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-slate-950 px-4 py-3 text-sm text-white font-black hover:bg-cyan-700 transition">
                                Pilih Buku Lain
                            </a>
                        @else
                            <a href="{{ route('katalog.buku') }}" class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-cyan-50 px-4 py-3 text-sm text-cyan-700 font-black hover:bg-cyan-100 transition">
                                Lihat Katalog
                            </a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <section class="aurora-card rounded-[28px] p-12 text-center">
                <i class="fa-solid fa-clock-rotate-left text-5xl text-amber-500"></i>
                <h3 class="mt-6 text-3xl font-black text-slate-900">Riwayat masih kosong</h3>
                <p class="mt-2 text-slate-500 font-semibold">Aktivitas pinjam buku akan tampil setelah kamu mengajukan buku.</p>
            </section>
        @endforelse
    </div>
</section>
@endsection
