@extends('layouts.petugas')

@section('title', 'Peminjaman')
@section('page_title', 'Peminjaman')

@section('content')
@php
    $menungguPinjam = $peminjaman->where('status_peminjaman', 'menunggu')->count();
    $menungguKembali = $peminjaman->where('status_pengembalian', 'menunggu')->count();
    $dipinjam = $peminjaman->where('status_peminjaman', 'dipinjam')->count();

    $statusLabel = function ($item) {
        if ($item->status_peminjaman === 'menunggu') return 'Menunggu pinjam';
        if ($item->status_pengembalian === 'menunggu') return 'Menunggu kembali';
        if ($item->status_pengembalian === 'ditolak') return 'Kembali ditolak';
        if ($item->status_peminjaman === 'dikembalikan') return 'Dikembalikan';
        if ($item->status_peminjaman === 'ditolak') return 'Ditolak';
        return 'Dipinjam';
    };

    $statusClass = function ($item) {
        if ($item->status_peminjaman === 'menunggu') return 'bg-amber-400/15 text-amber-100';
        if ($item->status_pengembalian === 'menunggu') return 'bg-blue-400/15 text-blue-100';
        if ($item->status_peminjaman === 'dikembalikan') return 'bg-emerald-400/15 text-emerald-100';
        if ($item->status_peminjaman === 'ditolak' || $item->status_pengembalian === 'ditolak') return 'bg-red-400/15 text-red-100';
        return 'bg-cyan-400/15 text-cyan-100';
    };
@endphp

<section class="petugas-panel rounded-[28px] p-6 md:p-8 mb-6">
    <div class="flex flex-col xl:flex-row xl:items-end xl:justify-between gap-5">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-lime-100">Sirkulasi</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Data Peminjaman</h2>
            <p class="mt-3 max-w-3xl text-emerald-50/75 font-semibold">
                Konfirmasi pengajuan agar stok buku di halaman user dan dashboard berubah otomatis.
            </p>
        </div>
        <a href="{{ route('petugas.pengembalian') }}" class="rounded-2xl bg-white/10 border border-white/10 px-5 py-3 font-black hover:bg-white/15 transition">
            <i class="fa-solid fa-rotate-left mr-2"></i>
            Pengembalian
        </a>
    </div>
</section>

<section class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="petugas-panel rounded-[24px] p-5">
        <p class="text-emerald-50/70 font-bold">Menunggu Pinjam</p>
        <p class="mt-3 text-4xl font-black text-amber-100">{{ $menungguPinjam }}</p>
    </div>
    <div class="petugas-panel rounded-[24px] p-5">
        <p class="text-emerald-50/70 font-bold">Menunggu Kembali</p>
        <p class="mt-3 text-4xl font-black text-blue-100">{{ $menungguKembali }}</p>
    </div>
    <div class="petugas-panel rounded-[24px] p-5">
        <p class="text-emerald-50/70 font-bold">Sedang Dipinjam</p>
        <p class="mt-3 text-4xl font-black text-cyan-100">{{ $dipinjam }}</p>
    </div>
</section>

<section class="petugas-panel rounded-[28px] p-5 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[1040px] text-left">
            <thead>
                <tr class="border-b border-white/10 text-xs uppercase tracking-[.18em] text-emerald-50/50">
                    <th class="p-4">User</th>
                    <th class="p-4">Buku</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Stok</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Diproses</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($peminjaman as $item)
                    <tr class="hover:bg-white/5 transition">
                        <td class="p-4">
                            <p class="font-black">{{ $item->user->nama ?? 'User dihapus' }}</p>
                            <p class="text-sm text-emerald-50/50">{{ $item->user->email ?? '-' }}</p>
                        </td>
                        <td class="p-4">
                            <p class="font-black">{{ $item->buku->judul ?? 'Buku dihapus' }}</p>
                            <p class="text-sm text-emerald-50/50">{{ $item->buku->penulis ?? '-' }}</p>
                        </td>
                        <td class="p-4">
                            <p class="font-bold">{{ optional($item->tgl_peminjaman)->format('d M Y') }}</p>
                            <p class="text-sm text-emerald-50/50">Tanggal kembali: {{ optional($item->tgl_pengembalian)->format('d M Y') ?? '-' }}</p>
                        </td>
                        <td class="p-4">
                            <span class="rounded-full bg-white/10 px-3 py-1 font-black">{{ $item->buku->stok ?? 0 }}</span>
                        </td>
                        <td class="p-4">
                            <span class="rounded-full px-3 py-1 text-xs font-black {{ $statusClass($item) }}">
                                {{ $statusLabel($item) }}
                            </span>
                            @if($item->catatan_admin)
                                <p class="mt-2 max-w-[220px] text-xs text-emerald-50/45">{{ $item->catatan_admin }}</p>
                            @endif
                        </td>
                        <td class="p-4 text-emerald-50/70 font-bold">{{ $item->admin->nama ?? '-' }}</td>
                        <td class="p-4">
                            <div class="flex flex-wrap items-center justify-center gap-2">
                                @if($item->status_peminjaman === 'menunggu')
                                    <form action="{{ route('petugas.peminjaman.approve', $item) }}" method="POST">
                                        @csrf
                                        <button class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-black hover:bg-emerald-600 transition">Setujui</button>
                                    </form>
                                    <form action="{{ route('petugas.peminjaman.reject', $item) }}" method="POST">
                                        @csrf
                                        <button class="rounded-xl bg-red-500 px-4 py-2 text-sm font-black hover:bg-red-600 transition">Tolak</button>
                                    </form>
                                @elseif($item->status_pengembalian === 'menunggu')
                                    <form action="{{ route('petugas.peminjaman.return.approve', $item) }}" method="POST">
                                        @csrf
                                        <button class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-black hover:bg-emerald-600 transition">Terima</button>
                                    </form>
                                    <form action="{{ route('petugas.peminjaman.return.reject', $item) }}" method="POST">
                                        @csrf
                                        <button class="rounded-xl bg-red-500 px-4 py-2 text-sm font-black hover:bg-red-600 transition">Tolak</button>
                                    </form>
                                @else
                                    <span class="text-sm font-bold text-emerald-50/45">Sudah diproses</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-12 text-center text-emerald-50/55 font-bold">Belum ada pengajuan peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
