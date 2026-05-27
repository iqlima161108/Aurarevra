@extends('layouts.app')

@section('title', 'Favorit')
@section('page_title', 'Favorit Saya')

@section('content')
<section class="aurora-card rounded-[28px] p-6 md:p-8 mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-pink-700">Rak pribadi</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Favorit Saya</h2>
            <p class="mt-3 text-slate-600 font-semibold">Buku yang kamu sukai dari katalog akan muncul di sini.</p>
        </div>

        <a href="{{ route('katalog.buku') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-slate-950 px-5 py-3 text-white font-black hover:bg-cyan-700 transition">
            <i class="fa-solid fa-plus"></i>
            Tambah dari Katalog
        </a>
    </div>
</section>

@if($koleksi->count() == 0)
    <section class="aurora-card rounded-[28px] p-12 text-center">
        <div class="mx-auto w-20 h-20 rounded-3xl bg-cyan-100 text-cyan-700 flex items-center justify-center text-4xl">
            <i class="fa-solid fa-book-open"></i>
        </div>
        <h3 class="mt-6 text-3xl font-black text-slate-900">Favorit masih kosong</h3>
        <p class="mt-2 text-slate-500 font-semibold">Mulai simpan buku favorit supaya lebih mudah ditemukan lagi.</p>
    </section>
@else
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6">
        @foreach($koleksi as $item)
            <article class="aurora-card rounded-[24px] overflow-hidden flex flex-col">
                <img src="{{ $item->gambar }}" alt="{{ $item->judul }}" class="h-72 w-full object-contain bg-slate-100 p-3">

                <div class="p-5 flex flex-col flex-1">
                    <div class="flex-1">
                        <span class="inline-flex rounded-full bg-pink-100 px-3 py-1 text-xs font-black text-pink-700">
                            {{ $item->genre }}
                        </span>
                        <h3 class="mt-4 text-2xl font-black text-slate-900 leading-tight">{{ $item->judul }}</h3>
                        <p class="mt-2 text-sm font-bold text-cyan-700">{{ $item->penulis }}</p>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-3">
                        <a href="{{ route('katalog.buku') }}" class="rounded-2xl bg-slate-950 px-4 py-3 text-center text-white font-black hover:bg-cyan-700 transition">
                            Katalog
                        </a>

                        <form action="{{ route('koleksi.hapus', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full rounded-2xl bg-red-50 px-4 py-3 text-red-700 font-black hover:bg-red-500 hover:text-white transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @endforeach
    </section>
@endif
@endsection
