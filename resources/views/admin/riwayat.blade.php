@extends('layouts.admin')

@section('title', 'Riwayat')
@section('page_title', 'Riwayat Peminjaman')

@section('content')
<section class="aurora-panel rounded-[28px] p-6 md:p-8 mb-6">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-amber-300">Arsip transaksi</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Riwayat Peminjaman</h2>
            <p class="mt-3 text-slate-300 font-semibold">Data yang selesai dikembalikan atau ditolak oleh admin/petugas.</p>
        </div>
        <a href="{{ route('admin.peminjaman') }}" class="rounded-2xl bg-cyan-500 px-5 py-3 font-black hover:bg-cyan-600 transition">
            <i class="fa-solid fa-repeat mr-2"></i>
            Peminjaman
        </a>
    </div>
</section>

<section class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Total riwayat</p>
        <p class="mt-3 text-4xl font-black">{{ $riwayat->count() }}</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Selesai</p>
        <p class="mt-3 text-4xl font-black text-emerald-200">{{ $riwayat->where('status_peminjaman', 'dikembalikan')->count() }}</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <p class="text-slate-300 font-bold">Ditolak</p>
        <p class="mt-3 text-4xl font-black text-red-200">{{ $riwayat->where('status_peminjaman', 'ditolak')->count() }}</p>
    </div>
</section>

<section class="aurora-panel rounded-[28px] p-5 overflow-x-auto">
    <table class="w-full min-w-[920px] text-left">
        <thead>
            <tr class="border-b border-white/10 text-xs uppercase tracking-[.18em] text-slate-400">
                <th class="p-4">User</th>
                <th class="p-4">Buku</th>
                <th class="p-4">Tanggal Pinjam</th>
                <th class="p-4">Tanggal Kembali</th>
                <th class="p-4">Dikembalikan</th>
                <th class="p-4">Status</th>
                <th class="p-4">Diproses</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($riwayat as $item)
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
                        <span class="rounded-full px-3 py-1 text-xs font-black {{ $item->status_peminjaman === 'dikembalikan' ? 'bg-emerald-400/15 text-emerald-200' : 'bg-red-400/15 text-red-200' }}">
                            {{ ucfirst($item->status_peminjaman) }}
                        </span>
                        @if($item->catatan_admin)
                            <p class="mt-2 text-xs text-slate-400">{{ $item->catatan_admin }}</p>
                        @endif
                    </td>
                    <td class="p-4 text-slate-300 font-bold">
                        {{ $item->admin->nama ?? '-' }}
                        @if($item->denda_berjalan > 0)
                            <p class="text-xs text-red-200 mt-1">Denda Rp{{ number_format($item->denda_berjalan, 0, ',', '.') }}</p>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                        <td colspan="7" class="p-12 text-center text-slate-400 font-bold">Belum ada riwayat admin.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection
