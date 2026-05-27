@extends('layouts.admin')

@section('title', 'Pengembalian')
@section('page_title', 'Pengembalian')

@section('content')
@php
    $menunggu = $pengembalian->where('status_pengembalian', 'menunggu')->count();
    $telat = $pengembalian->filter(fn($item) => $item->telat_berjalan > 0)->count();
    $selesai = $pengembalian->where('status_peminjaman', 'dikembalikan')->count();
@endphp

<section class="aurora-panel rounded-[28px] p-6 md:p-8 mb-6">
    <div class="flex flex-col xl:flex-row xl:items-end xl:justify-between gap-5">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-teal-300">Sirkulasi kembali</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Pengembalian Buku</h2>
            <p class="mt-3 max-w-3xl text-slate-300 font-semibold">
                Kelola pengajuan pengembalian. Jika lewat dari rencana kembali, denda otomatis dihitung Rp30.000 per hari.
            </p>
        </div>
    </div>
</section>

<section class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Menunggu Konfirmasi</p>
        <p class="mt-3 text-4xl font-black text-blue-200">{{ $menunggu }}</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Terlambat</p>
        <p class="mt-3 text-4xl font-black text-red-200">{{ $telat }}</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Selesai</p>
        <p class="mt-3 text-4xl font-black text-emerald-200">{{ $selesai }}</p>
    </div>
</section>

<section class="aurora-panel rounded-[28px] p-5 overflow-x-auto">
    <table class="w-full min-w-[1080px] text-left">
        <thead>
            <tr class="border-b border-white/10 text-xs uppercase tracking-[.18em] text-slate-400">
                <th class="p-4">User</th>
                <th class="p-4">Buku</th>
                <th class="p-4">Pinjam</th>
                <th class="p-4">Tanggal Kembali</th>
                <th class="p-4">Dikembalikan</th>
                <th class="p-4">Denda</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($pengembalian as $item)
                <tr class="hover:bg-white/5 transition">
                    <td class="p-4">
                        <p class="font-black">{{ $item->user->nama ?? 'User dihapus' }}</p>
                        <p class="text-sm text-slate-400">{{ $item->user->email ?? '-' }}</p>
                    </td>
                    <td class="p-4">
                        <p class="font-black">{{ $item->buku->judul ?? 'Buku dihapus' }}</p>
                        <p class="text-sm text-slate-400">{{ $item->buku->penulis ?? '-' }}</p>
                    </td>
                    <td class="p-4 text-slate-300 font-bold">{{ optional($item->tgl_peminjaman)->format('d M Y') }}</td>
                    <td class="p-4 text-slate-300 font-bold">{{ optional($item->tgl_pengembalian)->format('d M Y') ?? '-' }}</td>
                    <td class="p-4 text-slate-300 font-bold">{{ optional($item->tgl_dikembalikan)->format('d M Y') ?? '-' }}</td>
                    <td class="p-4">
                        <p class="font-black {{ $item->denda_berjalan > 0 ? 'text-red-200' : 'text-emerald-200' }}">
                            Rp{{ number_format($item->denda_berjalan, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-slate-400">{{ $item->telat_berjalan }} hari telat</p>
                    </td>
                    <td class="p-4">
                        @if($item->status_pengembalian === 'menunggu')
                            <span class="rounded-full bg-blue-400/15 text-blue-200 px-3 py-1 text-xs font-black">Menunggu kembali</span>
                        @elseif($item->status_peminjaman === 'dikembalikan')
                            <span class="rounded-full bg-emerald-400/15 text-emerald-200 px-3 py-1 text-xs font-black">Diterima</span>
                        @else
                            <span class="rounded-full bg-cyan-400/15 text-cyan-200 px-3 py-1 text-xs font-black">Dipinjam</span>
                        @endif
                    </td>
                    <td class="p-4">
                        <div class="flex flex-wrap justify-center gap-2">
                            @if($item->status_pengembalian === 'menunggu')
                                <form action="{{ route('admin.peminjaman.return.approve', $item) }}" method="POST">
                                    @csrf
                                    <button class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-black hover:bg-emerald-600 transition">Terima</button>
                                </form>
                                <form action="{{ route('admin.peminjaman.return.reject', $item) }}" method="POST">
                                    @csrf
                                    <button class="rounded-xl bg-red-500 px-4 py-2 text-sm font-black hover:bg-red-600 transition">Tolak</button>
                                </form>
                            @else
                                <span class="text-sm text-slate-400 font-bold">Sudah diproses</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="p-12 text-center text-slate-400 font-bold">Belum ada data pengembalian.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection
