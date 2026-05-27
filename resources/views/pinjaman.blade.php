@extends('layouts.app')

@section('title', 'Riwayat')
@section('page_title', 'Riwayat Peminjaman')

@section('content')
@php
    $badgePinjamanClass = function ($item) {
        if ($item->status_peminjaman === 'menunggu') return 'bg-amber-100 text-amber-700';
        if ($item->status_peminjaman === 'ditolak') return 'bg-red-100 text-red-700';
        if ($item->status_pengembalian === 'menunggu') return 'bg-blue-100 text-blue-700';
        if ($item->status_peminjaman === 'dikembalikan') return 'bg-emerald-100 text-emerald-700';
        return 'bg-cyan-100 text-cyan-700';
    };

    $labelPinjaman = function ($item) {
        if ($item->status_peminjaman === 'menunggu') return 'Menunggu konfirmasi pinjam';
        if ($item->status_peminjaman === 'ditolak') return 'Ditolak admin';
        if ($item->status_pengembalian === 'menunggu') return 'Menunggu konfirmasi kembali';
        if ($item->status_pengembalian === 'ditolak') return 'Pengembalian ditolak';
        if ($item->status_peminjaman === 'dikembalikan') return 'Selesai';
        return 'Sedang dipinjam';
    };
@endphp

<section class="aurora-card rounded-[28px] p-6 md:p-8 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-cyan-700">Sirkulasi buku</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Riwayat Peminjaman</h2>
            <p class="mt-3 text-slate-600 font-semibold">
                Pinjam dan pengembalian buku diproses setelah admin memberi konfirmasi.
            </p>
        </div>

        <a href="{{ route('katalog.buku') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-slate-950 px-5 py-3 text-white font-black hover:bg-cyan-700 transition">
            <i class="fa-solid fa-book-open"></i>
            Pinjam Buku
        </a>
    </div>
</section>

<section class="space-y-4">
    @forelse($peminjaman as $item)
        <article class="aurora-card rounded-[24px] p-5">
            <div class="flex flex-col md:flex-row md:items-center gap-5">
                <img src="{{ $item->buku?->cover_url }}" alt="{{ $item->buku?->judul }}" class="w-full md:w-28 h-52 md:h-36 rounded-2xl object-contain bg-slate-100 p-2">

                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="rounded-full px-3 py-1 text-xs font-black {{ $badgePinjamanClass($item) }}">
                            {{ $labelPinjaman($item) }}
                        </span>

                        @if($item->catatan_admin)
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-600">
                                {{ $item->catatan_admin }}
                            </span>
                        @endif
                    </div>

                    <h3 class="text-2xl font-black text-slate-900 leading-tight">{{ $item->buku->judul ?? 'Buku dihapus' }}</h3>
                    <p class="mt-1 text-sm font-bold text-cyan-700">{{ $item->buku->penulis ?? '-' }}</p>

                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                        <div class="rounded-2xl bg-white border border-slate-100 p-3">
                            <p class="text-xs font-black text-slate-400 uppercase">Tanggal Pinjam</p>
                            <p class="font-black text-slate-800">{{ optional($item->tgl_peminjaman)->format('d M Y') }}</p>
                        </div>
                        <div class="rounded-2xl bg-white border border-slate-100 p-3">
                            <p class="text-xs font-black text-slate-400 uppercase">Tanggal Kembali</p>
                            <p class="font-black text-slate-800">{{ optional($item->tgl_pengembalian)->format('d M Y') ?? '-' }}</p>
                        </div>
                        <div class="rounded-2xl bg-white border border-slate-100 p-3">
                            <p class="text-xs font-black text-slate-400 uppercase">Status Admin</p>
                            <p class="font-black text-slate-800">{{ $item->admin?->nama ?? 'Belum diproses' }}</p>
                        </div>
                    </div>

                    @if($item->telat_berjalan > 0)
                        <div class="mt-4 rounded-2xl bg-red-50 border border-red-100 p-4 text-red-700 font-bold">
                            Telat {{ $item->telat_berjalan }} hari. Estimasi denda Rp{{ number_format($item->denda_berjalan, 0, ',', '.') }}.
                        </div>
                    @endif
                </div>

                <div class="md:w-56 space-y-3">
                    <a href="{{ route('pinjaman.struk', $item) }}" class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-white border border-slate-200 px-4 py-3 text-slate-800 font-black hover:border-cyan-300 hover:text-cyan-700 transition">
                        <i class="fa-solid fa-receipt"></i>
                        Lihat Struk
                    </a>

                    @if($item->status_peminjaman === 'dipinjam' && $item->status_pengembalian !== 'menunggu')
                        <form action="{{ route('pinjaman.kembalikan', $item->id_pinjam) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full rounded-2xl bg-emerald-600 px-4 py-3 text-white font-black hover:bg-emerald-700 transition">
                                Ajukan Kembali
                            </button>
                        </form>
                    @elseif($item->status_pengembalian === 'menunggu')
                        <div class="rounded-2xl bg-blue-50 px-4 py-3 text-center text-blue-700 font-black">
                            Menunggu Admin
                        </div>
                    @else
                        <div class="rounded-2xl bg-slate-100 px-4 py-3 text-center text-slate-600 font-black">
                            Menunggu status terbaru
                        </div>
                    @endif
                </div>
            </div>
        </article>
    @empty
        <section class="aurora-card rounded-[28px] p-12 text-center">
            <i class="fa-solid fa-book-open text-5xl text-cyan-500"></i>
            <h3 class="mt-6 text-3xl font-black text-slate-900">Belum ada pinjaman</h3>
            <p class="mt-2 text-slate-500 font-semibold">Pilih buku dari katalog lalu kirim pengajuan pinjam.</p>
        </section>
    @endforelse
</section>
@endsection
