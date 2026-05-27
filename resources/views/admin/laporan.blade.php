@extends('layouts.admin')

@section('title', 'Laporan')
@section('page_title', 'Laporan')

@push('styles')
<style>
    @media print {
        .admin-sidebar, .admin-overlay, header, .no-print { display: none !important; }
        .admin-shell { margin-left: 0 !important; width: 100% !important; }
        body { background: white !important; color: #0f172a !important; }
        main { padding: 0 !important; }
        .aurora-panel { background: white !important; color: #0f172a !important; box-shadow: none !important; border: 1px solid #e5e7eb !important; }
        .print-table th, .print-table td { color: #0f172a !important; border-color: #e5e7eb !important; }
    }
</style>
@endpush

@section('content')
@php
    $maxChart = max((int) ($dataChart->max() ?? 0), (int) ($dataPengembalian->max() ?? 0), 1);
    $bulan = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    $statusLabel = function ($item) {
        if ($item->status_peminjaman === 'menunggu') return 'Menunggu pinjam';
        if ($item->status_pengembalian === 'menunggu') return 'Menunggu kembali';
        if ($item->status_peminjaman === 'dikembalikan') return 'Dikembalikan';
        if ($item->status_peminjaman === 'ditolak') return 'Ditolak';
        return 'Dipinjam';
    };
@endphp

<section class="aurora-panel rounded-[28px] p-6 md:p-8 mb-6">
    <div class="flex flex-col xl:flex-row xl:items-end xl:justify-between gap-5">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-orange-300">Dokumen sistem</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Laporan Aurarevra</h2>
            <p class="mt-3 max-w-3xl text-slate-300 font-semibold">
                Peminjaman, pengembalian, statistik grafik, buku, denda, dan rating tersusun di satu halaman yang bisa dicetak PDF.
            </p>
        </div>
        <div class="no-print flex flex-wrap gap-3">
            <button onclick="window.print()" class="rounded-2xl bg-cyan-500 px-5 py-3 font-black hover:bg-cyan-600 transition">
                <i class="fa-solid fa-print mr-2"></i>
                Print
            </button>
            <button onclick="window.print()" class="rounded-2xl bg-white/10 border border-white/10 px-5 py-3 font-black hover:bg-white/15 transition">
                <i class="fa-solid fa-file-pdf mr-2"></i>
                Cetak PDF
            </button>
        </div>
    </div>
</section>

<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Menunggu Pinjam</p>
        <p class="mt-3 text-4xl font-black text-amber-200">{{ $summary['menunggu_pinjam'] }}</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Menunggu Kembali</p>
        <p class="mt-3 text-4xl font-black text-blue-200">{{ $summary['menunggu_kembali'] }}</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Sedang Dipinjam</p>
        <p class="mt-3 text-4xl font-black text-cyan-200">{{ $summary['dipinjam'] }}</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Denda Belum Lunas</p>
        <p class="mt-3 text-3xl font-black text-red-200">Rp{{ number_format($summary['denda_belum_lunas'], 0, ',', '.') }}</p>
    </div>
</section>

<section class="grid grid-cols-1 xl:grid-cols-[1fr_.85fr] gap-6 mb-6">
    <div class="aurora-panel rounded-[28px] p-6">
        <h3 class="text-2xl font-black">Grafik Peminjaman & Pengembalian</h3>
        <p class="mt-1 text-sm text-slate-400 font-semibold">Berdasarkan bulan peminjaman dan pengembalian diterima.</p>

        <div class="mt-6 space-y-4">
            @for($i = 1; $i <= 12; $i++)
                @php
                    $total = (int) ($dataChart[$i] ?? 0);
                    $kembali = (int) ($dataPengembalian[$i] ?? 0);
                    $width = max(4, round(($total / $maxChart) * 100));
                    $returnWidth = max(4, round(($kembali / $maxChart) * 100));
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
        <h3 class="text-2xl font-black">Ringkasan Sistem</h3>
        <div class="mt-5 space-y-3">
            <div class="rounded-2xl bg-white/10 border border-white/10 p-4 flex items-center justify-between">
                <span class="font-bold text-slate-300">Total buku</span>
                <span class="text-2xl font-black">{{ $summary['total_buku'] }}</span>
            </div>
            <div class="rounded-2xl bg-white/10 border border-white/10 p-4 flex items-center justify-between">
                <span class="font-bold text-slate-300">Total user</span>
                <span class="text-2xl font-black">{{ $summary['total_user'] }}</span>
            </div>
            <div class="rounded-2xl bg-white/10 border border-white/10 p-4 flex items-center justify-between">
                <span class="font-bold text-slate-300">Total transaksi</span>
                <span class="text-2xl font-black">{{ $summary['total_peminjaman'] }}</span>
            </div>
            <div class="rounded-2xl bg-white/10 border border-white/10 p-4 flex items-center justify-between">
                <span class="font-bold text-slate-300">Selesai kembali</span>
                <span class="text-2xl font-black text-emerald-200">{{ $summary['dikembalikan'] }}</span>
            </div>
        </div>
    </div>
</section>

<section class="aurora-panel rounded-[28px] p-5 overflow-hidden mb-6">
    <div class="p-1 mb-4">
        <h3 class="text-2xl font-black">Peminjaman & Pengembalian</h3>
        <p class="text-sm text-slate-400 font-semibold">Setujui atau tolak pengajuan langsung dari laporan.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="print-table w-full min-w-[1120px] text-left">
            <thead>
                <tr class="border-b border-white/10 text-xs uppercase tracking-[.18em] text-slate-400">
                    <th class="p-4">User</th>
                    <th class="p-4">Buku</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Denda</th>
                    <th class="p-4">Diproses</th>
                    <th class="p-4 text-center no-print">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($peminjaman as $item)
                    <tr class="hover:bg-white/5 transition">
                        <td class="p-4">
                            <p class="font-black">{{ $item->user->nama ?? 'User dihapus' }}</p>
                            <p class="text-sm text-slate-400">{{ $item->user->email ?? '-' }}</p>
                        </td>
                        <td class="p-4">
                            <p class="font-black">{{ $item->buku->judul ?? 'Buku dihapus' }}</p>
                            <p class="text-sm text-slate-400">{{ $item->buku->penulis ?? '-' }}</p>
                        </td>
                        <td class="p-4">
                            <p class="font-bold">Pinjam: {{ optional($item->tgl_peminjaman)->format('d M Y') }}</p>
                            <p class="text-sm text-slate-400">Kembali: {{ optional($item->tgl_pengembalian)->format('d M Y') ?? '-' }}</p>
                            <p class="text-sm text-slate-400">Diterima: {{ optional($item->tgl_dikembalikan)->format('d M Y') ?? '-' }}</p>
                        </td>
                        <td class="p-4">
                            <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-black">
                                {{ $statusLabel($item) }}
                            </span>
                            @if($item->catatan_admin)
                                <p class="mt-2 max-w-[220px] text-xs text-slate-400">{{ $item->catatan_admin }}</p>
                            @endif
                        </td>
                        <td class="p-4 font-black">Rp{{ number_format($item->denda_berjalan, 0, ',', '.') }}</td>
                        <td class="p-4 text-slate-300 font-bold">{{ $item->admin->nama ?? '-' }}</td>
                        <td class="p-4 no-print">
                            <div class="flex flex-wrap items-center justify-center gap-2">
                                @if($item->status_peminjaman === 'menunggu')
                                    <form action="{{ route('admin.peminjaman.approve', $item) }}" method="POST">
                                        @csrf
                                        <button class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-black hover:bg-emerald-600 transition">Setujui</button>
                                    </form>
                                    <form action="{{ route('admin.peminjaman.reject', $item) }}" method="POST">
                                        @csrf
                                        <button class="rounded-xl bg-red-500 px-4 py-2 text-sm font-black hover:bg-red-600 transition">Tolak</button>
                                    </form>
                                @elseif($item->status_pengembalian === 'menunggu')
                                    <form action="{{ route('admin.peminjaman.return.approve', $item) }}" method="POST">
                                        @csrf
                                        <button class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-black hover:bg-emerald-600 transition">Terima</button>
                                    </form>
                                    <form action="{{ route('admin.peminjaman.return.reject', $item) }}" method="POST">
                                        @csrf
                                        <button class="rounded-xl bg-red-500 px-4 py-2 text-sm font-black hover:bg-red-600 transition">Tolak</button>
                                    </form>
                                @else
                                    <span class="rounded-xl bg-white/10 px-4 py-2 text-sm font-black text-slate-300">Sudah diproses</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-12 text-center text-slate-400 font-bold">Belum ada data peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <div class="aurora-panel rounded-[28px] p-6 overflow-x-auto">
        <h3 class="text-2xl font-black mb-4">Laporan Buku</h3>
        <table class="print-table w-full min-w-[820px] text-left">
            <thead>
                <tr class="border-b border-white/10 text-xs uppercase tracking-[.18em] text-slate-400">
                    <th class="p-3">Nama Buku</th>
                    <th class="p-3">Penulis</th>
                    <th class="p-3">Stok</th>
                    <th class="p-3">Dipinjam</th>
                    <th class="p-3">Rating</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($books as $book)
                    <tr>
                        <td class="p-3 font-bold">{{ $book->judul }}</td>
                        <td class="p-3">{{ $book->penulis }}</td>
                        <td class="p-3">{{ $book->stok }}</td>
                        <td class="p-3">{{ $book->peminjaman_count }}</td>
                        <td class="p-3">{{ number_format((float) $book->ratings_avg_rating, 1) }}/5</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-8 text-center text-slate-400">Belum ada buku.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="aurora-panel rounded-[28px] p-6 overflow-x-auto">
        <h3 class="text-2xl font-black mb-4">Rating Diterima</h3>
        <table class="print-table w-full min-w-[680px] text-left">
            <thead>
                <tr class="border-b border-white/10 text-xs uppercase tracking-[.18em] text-slate-400">
                    <th class="p-3">User</th>
                    <th class="p-3">Buku</th>
                    <th class="p-3">Rating</th>
                    <th class="p-3">Ulasan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($ratings as $rating)
                    <tr>
                        <td class="p-3">{{ $rating->user->nama ?? '-' }}</td>
                        <td class="p-3">{{ $rating->book->judul ?? '-' }}</td>
                        <td class="p-3">{{ $rating->rating }}/5</td>
                        <td class="p-3">{{ $rating->review ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-8 text-center text-slate-400">Belum ada rating diterima.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
