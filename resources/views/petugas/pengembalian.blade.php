@extends('layouts.petugas')

@section('title', 'Pengembalian')
@section('page_title', 'Pengembalian')

@section('content')
@php
    $menunggu = $pengembalian->where('status_pengembalian', 'menunggu')->count();
    $telat = $pengembalian->filter(fn($item) => $item->telat_berjalan > 0)->count();
    $selesai = $pengembalian->where('status_peminjaman', 'dikembalikan')->count();
@endphp

<section class="petugas-panel rounded-[28px] p-6 md:p-8 mb-6">
    <p class="text-sm font-black uppercase tracking-[.18em] text-teal-100">Sirkulasi kembali</p>
    <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Pengembalian Buku</h2>
    <p class="mt-3 max-w-3xl text-emerald-50/75 font-semibold">
        Konfirmasi pengembalian dan cek denda keterlambatan Rp30.000 per hari.
    </p>
</section>

<section class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="petugas-panel rounded-[24px] p-5">
        <p class="text-emerald-50/70 font-bold">Menunggu Konfirmasi</p>
        <p class="mt-3 text-4xl font-black text-blue-100">{{ $menunggu }}</p>
    </div>
    <div class="petugas-panel rounded-[24px] p-5">
        <p class="text-emerald-50/70 font-bold">Terlambat</p>
        <p class="mt-3 text-4xl font-black text-red-100">{{ $telat }}</p>
    </div>
    <div class="petugas-panel rounded-[24px] p-5">
        <p class="text-emerald-50/70 font-bold">Selesai</p>
        <p class="mt-3 text-4xl font-black text-emerald-100">{{ $selesai }}</p>
    </div>
</section>

<section class="petugas-panel rounded-[28px] p-5 overflow-x-auto">
    <table class="w-full min-w-[1080px] text-left">
        <thead>
            <tr class="border-b border-white/10 text-xs uppercase tracking-[.18em] text-emerald-50/50">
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
                        <p class="text-sm text-emerald-50/50">{{ $item->user->email ?? '-' }}</p>
                    </td>
                    <td class="p-4">
                        <p class="font-black">{{ $item->buku->judul ?? 'Buku dihapus' }}</p>
                        <p class="text-sm text-emerald-50/50">{{ $item->buku->penulis ?? '-' }}</p>
                    </td>
                    <td class="p-4 text-emerald-50/70 font-bold">{{ optional($item->tgl_peminjaman)->format('d M Y') }}</td>
                    <td class="p-4 text-emerald-50/70 font-bold">{{ optional($item->tgl_pengembalian)->format('d M Y') ?? '-' }}</td>
                    <td class="p-4 text-emerald-50/70 font-bold">{{ optional($item->tgl_dikembalikan)->format('d M Y') ?? '-' }}</td>
                    <td class="p-4">
                        <p class="font-black {{ $item->denda_berjalan > 0 ? 'text-red-100' : 'text-emerald-100' }}">
                            Rp{{ number_format($item->denda_berjalan, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-emerald-50/45">{{ $item->telat_berjalan }} hari telat</p>
                    </td>
                    <td class="p-4">
                        @if($item->status_pengembalian === 'menunggu')
                            <span class="rounded-full bg-blue-400/15 text-blue-100 px-3 py-1 text-xs font-black">Menunggu kembali</span>
                        @elseif($item->status_peminjaman === 'dikembalikan')
                            <span class="rounded-full bg-emerald-400/15 text-emerald-100 px-3 py-1 text-xs font-black">Diterima</span>
                        @else
                            <span class="rounded-full bg-cyan-400/15 text-cyan-100 px-3 py-1 text-xs font-black">Dipinjam</span>
                        @endif
                    </td>
                    <td class="p-4">
                        <div class="flex flex-wrap justify-center gap-2">
                            @if($item->status_pengembalian === 'menunggu')
                                <form action="{{ route('petugas.peminjaman.return.approve', $item) }}" method="POST">
                                    @csrf
                                    <button class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-black hover:bg-emerald-600 transition">Terima</button>
                                </form>
                                <form action="{{ route('petugas.peminjaman.return.reject', $item) }}" method="POST">
                                    @csrf
                                    <button class="rounded-xl bg-red-500 px-4 py-2 text-sm font-black hover:bg-red-600 transition">Tolak</button>
                                </form>
                            @else
                                <span class="text-sm text-emerald-50/45 font-bold">Sudah diproses</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="p-12 text-center text-emerald-50/55 font-bold">Belum ada data pengembalian.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection
