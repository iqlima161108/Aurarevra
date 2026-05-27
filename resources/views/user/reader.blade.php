@extends('layouts.app')

@section('title', 'Baca Buku')
@section('page_title', 'Ruang Baca')

@section('content')
@php
    $paragraphs = collect(preg_split("/\r\n|\n|\r/", $buku->isi_baca))
        ->map(fn($line) => trim($line))
        ->filter()
        ->values();
@endphp

<section class="aurora-card rounded-[28px] p-6 md:p-8 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-cyan-700">Ruang baca digital</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">{{ $buku->judul }}</h2>
            <p class="mt-3 text-slate-600 font-semibold">
                Akses baca aktif karena peminjaman kamu sudah disetujui admin atau petugas.
            </p>
        </div>

        <a href="{{ route('katalog.buku') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-white border border-slate-200 px-5 py-3 text-slate-800 font-black hover:border-cyan-300 transition">
            <i class="fa-solid fa-arrow-left"></i>
            Katalog
        </a>
    </div>
</section>

<section class="grid grid-cols-1 xl:grid-cols-[.7fr_1.3fr] gap-6">
    <aside class="aurora-card rounded-[28px] p-6 h-max">
        <div class="rounded-[24px] bg-slate-100 p-4">
            <img src="{{ $buku->cover_url }}" alt="{{ $buku->judul }}" class="w-full max-h-[520px] object-contain">
        </div>
        <div class="mt-5 space-y-3">
            <div class="rounded-2xl bg-white border border-slate-100 p-4">
                <p class="text-xs font-black uppercase text-slate-400">Penulis</p>
                <p class="mt-1 font-black text-slate-900">{{ $buku->penulis }}</p>
            </div>
            <div class="rounded-2xl bg-white border border-slate-100 p-4">
                <p class="text-xs font-black uppercase text-slate-400">Penerbit</p>
                <p class="mt-1 font-black text-slate-900">{{ $buku->penerbit }} · {{ $buku->tahun_terbit }}</p>
            </div>
            <div class="rounded-2xl bg-white border border-slate-100 p-4">
                <p class="text-xs font-black uppercase text-slate-400">Tanggal Kembali</p>
                <p class="mt-1 font-black text-slate-900">{{ optional($peminjaman->tgl_pengembalian)->format('d M Y') ?? '-' }}</p>
            </div>
        </div>
    </aside>

    <article class="aurora-card rounded-[28px] p-6 md:p-8">
        <div class="max-w-3xl mx-auto">
            @foreach($paragraphs as $index => $paragraph)
                @if($index === 0)
                    <p class="text-sm font-black uppercase tracking-[.18em] text-cyan-700">{{ $paragraph }}</p>
                @else
                    <p class="mt-5 text-lg leading-9 text-slate-700 font-medium">{{ $paragraph }}</p>
                @endif
            @endforeach
        </div>
    </article>
</section>
@endsection
