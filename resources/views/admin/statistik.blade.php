@extends('layouts.admin')

@section('title', 'Statistik')
@section('page_title', 'Statistik')

@section('content')
@php
    $maxChart = max((int) ($dataChart->max() ?? 0), (int) ($dataPengembalian->max() ?? 0), 1);
    $bulan = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
@endphp

<section class="aurora-panel rounded-[28px] p-6 md:p-8 mb-6">
    <p class="text-sm font-black uppercase tracking-[.18em] text-pink-300">Insight sistem</p>
    <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Statistik Aurarevra</h2>
    <p class="mt-3 max-w-3xl text-slate-300 font-semibold">
        Ringkasan jumlah akun, stok, peminjaman, dan buku paling sering dipinjam.
    </p>
</section>

<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Total Buku</p>
        <p class="mt-3 text-4xl font-black text-cyan-200">{{ $totalBuku }}</p>
        <p class="mt-2 text-sm text-slate-400">Stok tersedia {{ $totalStok }}</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Total User</p>
        <p class="mt-3 text-4xl font-black text-blue-200">{{ $totalUser }}</p>
        <p class="mt-2 text-sm text-slate-400">{{ $totalAdmin }} admin, {{ $totalPetugas }} petugas</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Total Peminjaman</p>
        <p class="mt-3 text-4xl font-black text-emerald-200">{{ $totalPeminjaman }}</p>
        <p class="mt-2 text-sm text-slate-400">{{ $totalAktif }} aktif</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Menunggu</p>
        <p class="mt-3 text-4xl font-black text-amber-200">{{ $totalMenunggu }}</p>
        <p class="mt-2 text-sm text-slate-400">{{ $totalSelesai }} selesai</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Total Denda</p>
        <p class="mt-3 text-3xl font-black text-red-200">Rp{{ number_format($totalDenda, 0, ',', '.') }}</p>
        <p class="mt-2 text-sm text-slate-400">Belum lunas Rp{{ number_format($dendaBelumLunas, 0, ',', '.') }}</p>
    </div>
</section>

<section class="grid grid-cols-1 xl:grid-cols-[1fr_.9fr] gap-6">
    <div class="aurora-panel rounded-[28px] p-6">
        <h3 class="text-2xl font-black">Grafik Peminjaman & Pengembalian</h3>
        <p class="mt-1 text-sm text-slate-400 font-semibold">Berdasarkan bulan peminjaman dan pengembalian diterima.</p>

        <div class="mt-6 space-y-4">
            @for($i = 1; $i <= 12; $i++)
                @php
                    $total = (int) ($dataChart[$i] ?? 0);
                    $kembali = (int) ($dataPengembalian[$i] ?? 0);
                    $width = max(6, round(($total / $maxChart) * 100));
                    $returnWidth = max(6, round(($kembali / $maxChart) * 100));
                @endphp
                <div>
                    <div class="flex items-center justify-between text-sm font-bold text-slate-300 mb-2">
                        <span>{{ $bulan[$i] }}</span>
                        <span>{{ $total }} pinjam / {{ $kembali }} kembali</span>
                    </div>
                    <div class="h-3 rounded-full bg-white/10 overflow-hidden mb-2">
                        <div class="h-full rounded-full bg-gradient-to-r from-cyan-400 via-blue-500 to-violet-500" style="width: {{ $width }}%"></div>
                    </div>
                    <div class="h-3 rounded-full bg-white/10 overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-teal-500" style="width: {{ $returnWidth }}%"></div>
                    </div>
                </div>
            @endfor
        </div>
    </div>

    <div class="aurora-panel rounded-[28px] p-6">
        <h3 class="text-2xl font-black">Buku Populer</h3>
        <p class="mt-1 text-sm text-slate-400 font-semibold">Urutan dari jumlah peminjaman terbanyak.</p>

        <div class="mt-6 space-y-3">
            @forelse($bukuPopuler as $book)
                <div class="rounded-2xl bg-white/10 border border-white/10 p-4 flex items-center gap-4">
                    <img src="{{ $book->cover_url }}" alt="{{ $book->judul }}" class="w-14 h-20 rounded-xl object-contain bg-slate-900 p-1">
                    <div class="min-w-0 flex-1">
                        <h4 class="font-black truncate">{{ $book->judul }}</h4>
                        <p class="text-sm text-cyan-200 font-bold">{{ $book->penulis }}</p>
                        <p class="text-xs text-slate-400 mt-1">Stok {{ $book->stok }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-black">{{ $book->peminjaman_count }}</p>
                        <p class="text-xs text-slate-400 font-bold">pinjam</p>
                        <p class="mt-1 text-xs text-amber-200 font-black">{{ number_format((float) $book->ratings_avg_rating, 1) }}/5</p>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-white/15 p-10 text-center text-slate-400 font-bold">
                    Belum ada peminjaman.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
