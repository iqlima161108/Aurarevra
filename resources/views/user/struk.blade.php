@extends('layouts.app')

@section('title', 'Struk Peminjaman')
@section('page_title', 'Struk Peminjaman')

@push('styles')
<style>
    @media print {
        body { background: white !important; }
        .sidebar, .sidebar-overlay, header, .no-print { display: none !important; }
        .page-shell { padding-left: 0 !important; }
        main { padding: 0 !important; }
        .print-receipt {
            box-shadow: none !important;
            border: 1px solid #e5e7eb !important;
            background: white !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $statusLabel = match (true) {
        $peminjaman->status_peminjaman === 'menunggu' => 'Menunggu konfirmasi pinjam',
        $peminjaman->status_peminjaman === 'ditolak' => 'Peminjaman ditolak',
        $peminjaman->status_pengembalian === 'menunggu' => 'Menunggu konfirmasi kembali',
        $peminjaman->status_pengembalian === 'ditolak' => 'Pengembalian ditolak',
        $peminjaman->status_peminjaman === 'dikembalikan' => 'Selesai dikembalikan',
        default => 'Sedang dipinjam',
    };

    $statusClass = match (true) {
        $peminjaman->status_peminjaman === 'ditolak' || $peminjaman->status_pengembalian === 'ditolak' => 'bg-red-100 text-red-700',
        $peminjaman->status_peminjaman === 'dikembalikan' => 'bg-emerald-100 text-emerald-700',
        $peminjaman->status_peminjaman === 'menunggu' || $peminjaman->status_pengembalian === 'menunggu' => 'bg-amber-100 text-amber-700',
        default => 'bg-cyan-100 text-cyan-700',
    };
@endphp

<section class="aurora-card rounded-[28px] p-6 md:p-8 mb-6 no-print">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-cyan-700">Bukti transaksi</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Struk Peminjaman</h2>
            <p class="mt-3 text-slate-600 font-semibold">Struk rapi untuk bukti pengajuan, peminjaman, dan pengembalian buku.</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-2xl bg-slate-950 px-5 py-3 text-white font-black hover:bg-cyan-700 transition">
                <i class="fa-solid fa-print"></i>
                Cetak
            </button>
            <a href="{{ route('riwayat') }}" class="inline-flex items-center gap-2 rounded-2xl bg-white border border-slate-200 px-5 py-3 text-slate-800 font-black hover:border-cyan-300 transition">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>
</section>

<section class="max-w-4xl mx-auto">
    <article class="print-receipt aurora-card rounded-[28px] overflow-hidden">
        <div class="bg-slate-950 text-white p-6 md:p-8 relative overflow-hidden">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-400 via-blue-500 to-violet-600 flex items-center justify-center text-3xl shadow-xl">
                        <i class="fa-solid fa-book-open-reader"></i>
                    </div>
                    <div>
                        <h3 class="text-3xl font-black">Aurarevra</h3>
                        <p class="text-slate-300 font-semibold">Digital Library Receipt</p>
                    </div>
                </div>

                <div class="text-left md:text-right">
                    <p class="text-sm font-black uppercase tracking-[.18em] text-cyan-200">Kode Struk</p>
                    <p class="mt-1 text-2xl font-black">ARV-{{ str_pad($peminjaman->id_pinjam, 5, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>
        </div>

        <div class="p-6 md:p-8">
            <div class="flex flex-col md:flex-row gap-6">
                <img src="{{ $peminjaman->buku?->cover_url }}" alt="{{ $peminjaman->buku?->judul }}" class="w-full md:w-40 h-64 md:h-56 rounded-2xl object-contain bg-slate-100 p-2">

                <div class="flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full px-3 py-1 text-xs font-black {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-600">
                            #{{ $peminjaman->id_pinjam }}
                        </span>
                    </div>

                    <h3 class="mt-4 text-3xl font-black text-slate-950 leading-tight">{{ $peminjaman->buku->judul ?? 'Buku dihapus' }}</h3>
                    <p class="mt-2 text-cyan-700 font-black">{{ $peminjaman->buku->penulis ?? '-' }}</p>
                    <p class="mt-4 text-slate-600 font-semibold leading-relaxed">{{ $peminjaman->buku->deskripsi ?? 'Data deskripsi belum tersedia.' }}</p>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="rounded-2xl bg-white border border-slate-100 p-5">
                    <p class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Nama Peminjam</p>
                    <p class="mt-2 text-xl font-black text-slate-900">{{ $peminjaman->user->nama ?? auth()->user()->nama }}</p>
                    <p class="text-sm font-semibold text-slate-500">{{ $peminjaman->user->email ?? auth()->user()->email }}</p>
                </div>

                <div class="rounded-2xl bg-white border border-slate-100 p-5">
                    <p class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Diproses Oleh</p>
                    <p class="mt-2 text-xl font-black text-slate-900">{{ $peminjaman->admin->nama ?? 'Belum diproses' }}</p>
                    <p class="text-sm font-semibold text-slate-500">Admin/Petugas Aurarevra</p>
                </div>

                <div class="rounded-2xl bg-white border border-slate-100 p-5">
                    <p class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Tanggal Pinjam</p>
                    <p class="mt-2 text-xl font-black text-slate-900">{{ optional($peminjaman->tgl_peminjaman)->format('d M Y') }}</p>
                </div>

                <div class="rounded-2xl bg-white border border-slate-100 p-5">
                    <p class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Tanggal Kembali</p>
                    <p class="mt-2 text-xl font-black text-slate-900">{{ optional($peminjaman->tgl_pengembalian)->format('d M Y') ?? '-' }}</p>
                </div>

                <div class="rounded-2xl bg-white border border-slate-100 p-5">
                    <p class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Dikembalikan</p>
                    <p class="mt-2 text-xl font-black text-slate-900">{{ optional($peminjaman->tgl_dikembalikan)->format('d M Y') ?? '-' }}</p>
                </div>

                <div class="rounded-2xl bg-white border border-slate-100 p-5">
                    <p class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Denda</p>
                    <p class="mt-2 text-xl font-black text-slate-900">Rp{{ number_format($peminjaman->denda_berjalan, 0, ',', '.') }}</p>
                    <p class="text-sm font-semibold text-slate-500">{{ $peminjaman->telat_berjalan }} hari terlambat</p>
                </div>
            </div>

            @if($peminjaman->catatan_admin)
                <div class="mt-5 rounded-2xl bg-amber-50 border border-amber-100 p-5">
                    <p class="text-xs font-black uppercase tracking-[.14em] text-amber-600">Catatan</p>
                    <p class="mt-2 font-semibold text-amber-800">{{ $peminjaman->catatan_admin }}</p>
                </div>
            @endif

            <div class="mt-8 border-t border-dashed border-slate-200 pt-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <p class="font-black text-slate-900">Terima kasih sudah membaca bersama Aurarevra.</p>
                    <p class="text-sm font-semibold text-slate-500">Simpan struk ini sebagai bukti aktivitas peminjaman.</p>
                </div>
                <div class="rounded-2xl bg-slate-950 px-5 py-4 text-white text-center">
                    <p class="text-xs font-black uppercase tracking-[.14em] text-cyan-200">Status</p>
                    <p class="font-black">{{ $statusLabel }}</p>
                </div>
            </div>
        </div>
    </article>
</section>
@endsection
