@extends('layouts.admin')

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
        if ($item->status_peminjaman === 'menunggu') return 'bg-amber-400/15 text-amber-200';
        if ($item->status_pengembalian === 'menunggu') return 'bg-blue-400/15 text-blue-200';
        if ($item->status_peminjaman === 'dikembalikan') return 'bg-emerald-400/15 text-emerald-200';
        if ($item->status_peminjaman === 'ditolak' || $item->status_pengembalian === 'ditolak') return 'bg-red-400/15 text-red-200';
        return 'bg-cyan-400/15 text-cyan-200';
    };
@endphp

<section class="aurora-panel rounded-[28px] p-6 md:p-8 mb-6">
    <div class="flex flex-col xl:flex-row xl:items-end xl:justify-between gap-5">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-emerald-300">Konfirmasi admin</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Data Peminjaman</h2>
            <p class="mt-3 max-w-3xl text-slate-300 font-semibold">
                Setujui peminjaman untuk mengurangi stok. Setujui pengembalian untuk menambah stok kembali.
            </p>
        </div>
        <a href="{{ route('admin.pengembalian') }}" class="rounded-2xl bg-white/10 border border-white/10 px-5 py-3 font-black hover:bg-white/15 transition">
            <i class="fa-solid fa-rotate-left mr-2"></i>
            Pengembalian
        </a>
    </div>
</section>

<section class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Menunggu Pinjam</p>
        <p class="mt-3 text-4xl font-black text-amber-200">{{ $menungguPinjam }}</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Menunggu Kembali</p>
        <p class="mt-3 text-4xl font-black text-blue-200">{{ $menungguKembali }}</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Sedang Dipinjam</p>
        <p class="mt-3 text-4xl font-black text-cyan-200">{{ $dipinjam }}</p>
    </div>
</section>

<section class="aurora-panel rounded-[28px] p-5 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[1040px] text-left">
            <thead>
                <tr class="border-b border-white/10 text-xs uppercase tracking-[.18em] text-slate-400">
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
                            <p class="text-sm text-slate-400">{{ $item->user->email ?? '-' }}</p>
                        </td>
                        <td class="p-4">
                            <p class="font-black">{{ $item->buku->judul ?? 'Buku dihapus' }}</p>
                            <p class="text-sm text-slate-400">{{ $item->buku->penulis ?? '-' }}</p>
                        </td>
                        <td class="p-4">
                            <p class="font-bold">{{ optional($item->tgl_peminjaman)->format('d M Y') }}</p>
                            <p class="text-sm text-slate-400">Tanggal kembali: {{ optional($item->tgl_pengembalian)->format('d M Y') ?? '-' }}</p>
                        </td>
                        <td class="p-4">
                            <span class="rounded-full bg-white/10 px-3 py-1 font-black">{{ $item->buku->stok ?? 0 }}</span>
                        </td>
                        <td class="p-4">
                            <span class="rounded-full px-3 py-1 text-xs font-black {{ $statusClass($item) }}">
                                {{ $statusLabel($item) }}
                            </span>
                            @if($item->catatan_admin)
                                <p class="mt-2 max-w-[220px] text-xs text-slate-400">{{ $item->catatan_admin }}</p>
                            @endif
                        </td>
                        <td class="p-4 text-slate-300 font-bold">{{ $item->admin->nama ?? '-' }}</td>
                        <td class="p-4">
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
                                    <span class="text-sm font-bold text-slate-400">Sudah diproses</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-12 text-center text-slate-400 font-bold">Belum ada pengajuan peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
