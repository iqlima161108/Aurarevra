@extends('layouts.admin')

@section('title', 'Denda')
@section('page_title', 'Denda')

@section('content')
@php
    $totalDenda = $denda->sum(fn($item) => $item->denda_berjalan);
    $belumLunas = $denda->where('status_denda', 'belum')->sum('denda_total');
@endphp

<section class="aurora-panel rounded-[28px] p-6 md:p-8 mb-6">
    <p class="text-sm font-black uppercase tracking-[.18em] text-red-300">Keterlambatan</p>
    <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Kelola Denda</h2>
    <p class="mt-3 max-w-3xl text-slate-300 font-semibold">
        Denda dihitung otomatis Rp30.000 per hari berdasarkan rencana tanggal kembali yang dipilih user.
    </p>
</section>

<section class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Data Denda</p>
        <p class="mt-3 text-4xl font-black">{{ $denda->count() }}</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Total Denda</p>
        <p class="mt-3 text-3xl font-black text-red-200">Rp{{ number_format($totalDenda, 0, ',', '.') }}</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Belum Lunas</p>
        <p class="mt-3 text-3xl font-black text-amber-200">Rp{{ number_format($belumLunas, 0, ',', '.') }}</p>
    </div>
</section>

<section class="aurora-panel rounded-[28px] p-5 overflow-x-auto">
    <table class="w-full min-w-[1040px] text-left">
        <thead>
            <tr class="border-b border-white/10 text-xs uppercase tracking-[.18em] text-slate-400">
                <th class="p-4">User</th>
                <th class="p-4">Buku</th>
                <th class="p-4">Tanggal Kembali</th>
                <th class="p-4">Dikembalikan</th>
                <th class="p-4">Telat</th>
                <th class="p-4">Denda</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($denda as $item)
                <tr class="hover:bg-white/5 transition">
                    <td class="p-4">
                        <p class="font-black">{{ $item->user->nama ?? 'User dihapus' }}</p>
                        <p class="text-sm text-slate-400">{{ $item->user->email ?? '-' }}</p>
                    </td>
                    <td class="p-4">
                        <p class="font-black">{{ $item->buku->judul ?? 'Buku dihapus' }}</p>
                        <p class="text-sm text-slate-400">{{ $item->buku->penulis ?? '-' }}</p>
                    </td>
                    <td class="p-4 text-slate-300 font-bold">{{ optional($item->tgl_pengembalian)->format('d M Y') ?? '-' }}</td>
                    <td class="p-4 text-slate-300 font-bold">{{ optional($item->tgl_dikembalikan)->format('d M Y') ?? '-' }}</td>
                    <td class="p-4 font-black text-red-200">{{ $item->telat_berjalan }} hari</td>
                    <td class="p-4 font-black text-red-200">Rp{{ number_format($item->denda_berjalan, 0, ',', '.') }}</td>
                    <td class="p-4">
                        <span class="rounded-full px-3 py-1 text-xs font-black {{ $item->status_denda === 'belum' ? 'bg-amber-400/15 text-amber-200' : 'bg-emerald-400/15 text-emerald-200' }}">
                            {{ ucfirst($item->status_denda) }}
                        </span>
                    </td>
                    <td class="p-4">
                        @if($item->denda_berjalan > 0 && $item->status_denda === 'belum')
                            <div class="flex flex-wrap justify-center gap-2">
                                <form action="{{ route('admin.denda.lunas', $item) }}" method="POST">
                                    @csrf
                                    <button class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-black hover:bg-emerald-600 transition">Lunas</button>
                                </form>
                                <form action="{{ route('admin.denda.bebaskan', $item) }}" method="POST">
                                    @csrf
                                    <button class="rounded-xl bg-slate-600 px-4 py-2 text-sm font-black hover:bg-slate-700 transition">Bebaskan</button>
                                </form>
                            </div>
                        @else
                            <span class="block text-center text-sm text-slate-400 font-bold">Selesai</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="p-12 text-center text-slate-400 font-bold">Belum ada denda keterlambatan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection
