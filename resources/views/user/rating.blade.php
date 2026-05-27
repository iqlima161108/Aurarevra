@extends('layouts.app')

@section('title', 'Rating')
@section('page_title', 'Rating Buku')

@section('content')
<section class="aurora-card rounded-[28px] p-6 md:p-8 mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-yellow-700">Ulasan pembaca</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Rating Buku</h2>
            <p class="mt-3 text-slate-600 font-semibold">
                Kamu hanya bisa memberi rating untuk buku yang sudah selesai dipinjam dan pengembaliannya diterima.
            </p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-100 px-5 py-4 text-center">
            <p class="text-3xl font-black text-slate-900">{{ $totalSelesai ?? $books->count() }}</p>
            <p class="text-xs font-black uppercase text-slate-500">Bisa dirating</p>
        </div>
    </div>
</section>

<section class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    @forelse($books as $book)
        @php
            $myRating = $book->ratings->firstWhere('user_id', auth()->id());
            $reviewCount = $book->ratings->count();
        @endphp

        <article class="aurora-card rounded-[24px] overflow-hidden">
            <div class="grid grid-cols-1 sm:grid-cols-[180px_1fr]">
                <img src="{{ $book->cover_url }}" alt="{{ $book->judul }}" class="w-full h-72 sm:h-full object-contain bg-slate-100 p-3">

                <div class="p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-2xl font-black text-slate-900 leading-tight">{{ $book->judul }}</h3>
                            <p class="mt-1 text-sm font-bold text-cyan-700">{{ $book->penulis }}</p>
                        </div>

                        <div class="rounded-2xl bg-yellow-100 px-3 py-2 text-yellow-700 font-black whitespace-nowrap">
                            <i class="fa-solid fa-star"></i>
                            {{ number_format($book->rating_rata_rata, 1) }}
                        </div>
                    </div>

                    <p class="mt-4 text-sm font-semibold text-slate-500">{{ $reviewCount }} ulasan tersimpan</p>

                    <form action="{{ route('rating.store', $book->id_buku) }}" method="POST" class="mt-5 space-y-3">
                        @csrf

                        <div class="grid grid-cols-5 gap-2">
                            @for($i = 1; $i <= 5; $i++)
                                <label class="cursor-pointer">
                                    <input type="radio" name="rating" value="{{ $i }}" class="peer sr-only" {{ (int) optional($myRating)->rating === $i ? 'checked' : '' }} required>
                                    <span class="block rounded-2xl border border-slate-200 bg-white px-2 py-3 text-center font-black text-slate-500 peer-checked:bg-yellow-400 peer-checked:text-slate-950 peer-checked:border-yellow-400">
                                        {{ $i }}
                                    </span>
                                </label>
                            @endfor
                        </div>

                        <textarea name="review" rows="3" placeholder="Tulis ulasan singkat..." class="w-full rounded-2xl bg-white border border-slate-200 p-4 text-sm font-semibold text-slate-700 outline-none focus:border-cyan-400">{{ optional($myRating)->review }}</textarea>

                        <button type="submit" class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-white font-black hover:bg-cyan-700 transition">
                            {{ $myRating ? 'Perbarui Rating' : 'Simpan Rating' }}
                        </button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <section class="xl:col-span-2 aurora-card rounded-[28px] p-12 text-center">
            <i class="fa-solid fa-star text-5xl text-yellow-500"></i>
            <h3 class="mt-6 text-3xl font-black text-slate-900">Belum ada buku untuk dirating</h3>
            <p class="mt-2 text-slate-500 font-semibold">
                Selesaikan peminjaman dan tunggu pengembalian diterima admin, nanti bukunya muncul di sini.
            </p>
            <a href="{{ route('riwayat') }}" class="mt-6 inline-flex items-center justify-center gap-2 rounded-2xl bg-slate-950 px-5 py-3 text-white font-black hover:bg-cyan-700 transition">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Cek Riwayat
            </a>
        </section>
    @endforelse
</section>
@endsection
