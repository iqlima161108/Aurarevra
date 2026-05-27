@extends('layouts.app')

@section('title', 'Katalog')
@section('page_title', 'Katalog Buku')

@section('content')
<section class="aurora-card rounded-[28px] p-6 md:p-8 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-cyan-700">Katalog Aurarevra</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Temukan bacaanmu</h2>
            <p class="mt-3 max-w-2xl text-slate-600 font-semibold">
                Pinjam buku akan masuk sebagai pengajuan. Tombol baca aktif setelah peminjaman disetujui admin atau petugas.
            </p>
        </div>

        <div class="grid grid-cols-3 gap-3 min-w-[260px]">
            <div class="bg-white rounded-2xl p-4 text-center border border-slate-100">
                <p class="text-2xl font-black text-slate-900">{{ $books->count() }}</p>
                <p class="text-xs font-black text-slate-500 uppercase">Buku</p>
            </div>
            <div class="bg-white rounded-2xl p-4 text-center border border-slate-100">
                <p class="text-2xl font-black text-emerald-600">{{ $books->sum('stok') }}</p>
                <p class="text-xs font-black text-slate-500 uppercase">Stok</p>
            </div>
            <div class="bg-white rounded-2xl p-4 text-center border border-slate-100">
                <p class="text-2xl font-black text-amber-600">{{ number_format($books->avg(fn($book) => $book->rating_rata_rata), 1) }}</p>
                <p class="text-xs font-black text-slate-500 uppercase">Rating</p>
            </div>
        </div>
    </div>

    <form action="{{ route('katalog.buku') }}" method="GET" class="mt-6 flex flex-col md:flex-row gap-3">
        <input
            type="search"
            name="q"
            value="{{ request('q') }}"
            placeholder="Cari judul, penulis, atau penerbit..."
            class="min-w-0 flex-1 rounded-2xl bg-white border border-slate-200 px-5 py-3 font-bold text-slate-700 outline-none focus:border-cyan-400"
        >
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-slate-950 px-5 py-3 text-white font-black hover:bg-cyan-700 transition">
            <i class="fa-solid fa-magnifying-glass"></i>
            Cari
        </button>
    </form>
</section>

<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6">
    @forelse($books as $book)
        @php
            $isReadable = $readableBookIds->contains($book->id_buku);
            $canRate = $eligibleRatingBookIds->contains($book->id_buku);
            $myRating = $myRatings->get($book->id_buku);
            $approvedReviews = $book->ratings->where('status', 'disetujui');
        @endphp

        <article class="aurora-card rounded-[24px] overflow-hidden flex flex-col">
            <div class="relative h-72 bg-slate-100 flex items-center justify-center">
                <img src="{{ $book->cover_url }}" alt="{{ $book->judul }}" class="w-full h-full object-contain p-4">
                <div class="absolute top-4 left-4 rounded-full bg-white/90 px-3 py-1 text-xs font-black text-slate-700">
                    {{ $book->tahun_terbit }}
                </div>
                <div class="absolute top-4 right-4 rounded-full px-3 py-1 text-xs font-black {{ $book->stok > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                    Stok {{ $book->stok }}
                </div>

                <form action="{{ route('koleksi.tambah') }}" method="POST" class="absolute bottom-4 right-4">
                    @csrf
                    <input type="hidden" name="judul" value="{{ $book->judul }}">
                    <input type="hidden" name="penulis" value="{{ $book->penulis }}">
                    <input type="hidden" name="genre" value="{{ $book->penerbit }}">
                    <input type="hidden" name="gambar" value="{{ $book->cover_url }}">
                    <button type="submit" title="Tambah ke favorit" class="h-12 w-12 rounded-2xl bg-white/95 text-pink-600 shadow-xl hover:bg-pink-600 hover:text-white transition">
                        <i class="fa-solid fa-heart"></i>
                    </button>
                </form>
            </div>

            <div class="p-5 flex flex-col flex-1">
                <div class="flex-1">
                    <h3 class="text-2xl font-black text-slate-900 leading-tight">{{ $book->judul }}</h3>
                    <p class="mt-2 text-sm font-bold text-cyan-700">{{ $book->penulis }}</p>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">{{ $book->deskripsi }}</p>
                </div>

                <div class="mt-5 flex items-center justify-between rounded-2xl bg-white p-3 border border-slate-100">
                    <span class="text-sm font-black text-slate-600">{{ $book->penerbit }}</span>
                    <span class="text-sm font-black text-amber-600">
                        <i class="fa-solid fa-star"></i>
                        {{ number_format($book->rating_rata_rata, 1) }}
                    </span>
                </div>

                <div class="mt-5 space-y-3">
                    <form action="{{ route('pinjaman.store') }}" method="POST" class="space-y-3">
                        @csrf
                        <input type="hidden" name="buku_id" value="{{ $book->id_buku }}">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="block">
                                <span class="block mb-2 text-xs font-black uppercase text-slate-500">Tanggal Pinjam</span>
                                <input type="date" name="tgl_peminjaman" value="{{ now()->toDateString() }}" min="{{ now()->toDateString() }}" class="w-full rounded-2xl bg-white border border-slate-200 px-3 py-3 text-sm font-bold text-slate-700 outline-none focus:border-cyan-400">
                            </label>
                            <label class="block">
                                <span class="block mb-2 text-xs font-black uppercase text-slate-500">Tanggal Kembali</span>
                                <input type="date" name="tgl_pengembalian" min="{{ now()->toDateString() }}" class="w-full rounded-2xl bg-white border border-slate-200 px-3 py-3 text-sm font-bold text-slate-700 outline-none focus:border-cyan-400" required>
                            </label>
                        </div>
                        <button type="submit" {{ $book->stok <= 0 ? 'disabled' : '' }} class="w-full rounded-2xl px-4 py-3 text-white font-black {{ $book->stok <= 0 ? 'bg-slate-300 cursor-not-allowed' : 'bg-slate-950 hover:bg-cyan-700 transition' }}">
                            Pinjam
                        </button>
                    </form>

                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('buku.read', $book) }}" class="inline-flex items-center justify-center gap-2 rounded-2xl px-4 py-3 font-black transition {{ $isReadable ? 'bg-cyan-600 text-white hover:bg-cyan-700' : 'bg-white border border-slate-200 text-slate-800 hover:border-cyan-300' }}">
                            <i class="fa-solid fa-book-open-reader"></i>
                            Baca
                        </a>
                        <button type="button" onclick="openRatingModal('ratingModal{{ $book->id_buku }}')" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-white border border-slate-200 px-4 py-3 text-slate-800 font-black hover:border-yellow-300 hover:text-yellow-700 transition">
                            <i class="fa-solid fa-star"></i>
                            Rating
                        </button>
                    </div>
                </div>
            </div>
        </article>

        <div id="ratingModal{{ $book->id_buku }}" class="modal-shell" aria-hidden="true">
            <div class="modal-card p-6 relative">
                <button type="button" onclick="closeRatingModal('ratingModal{{ $book->id_buku }}')" class="absolute right-5 top-5 h-10 w-10 rounded-2xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>

                <div class="pr-12">
                    <div class="h-14 w-14 rounded-2xl bg-yellow-100 text-yellow-600 flex items-center justify-center text-2xl">
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <h3 class="mt-5 text-2xl font-black text-slate-950">Rating {{ $book->judul }}</h3>
                    <p class="mt-2 text-slate-600 font-semibold">Rating tampil di katalog setelah diterima admin.</p>
                </div>

                @if($myRating)
                    <div class="mt-5 rounded-2xl bg-white border border-slate-100 p-4">
                        <p class="text-xs font-black uppercase tracking-[.14em] text-slate-400">Rating riwayat</p>
                        <div class="mt-2 flex items-center justify-between gap-3">
                            <p class="text-2xl font-black text-amber-600">
                                <i class="fa-solid fa-star"></i>
                                {{ $myRating->rating }}/5
                            </p>
                            <span class="rounded-full px-3 py-1 text-xs font-black {{ $myRating->status === 'disetujui' ? 'bg-emerald-100 text-emerald-700' : ($myRating->status === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ ucfirst($myRating->status) }}
                            </span>
                        </div>
                        <p class="mt-3 text-sm font-semibold text-slate-600">{{ $myRating->review ?: 'Tanpa ulasan tertulis.' }}</p>
                    </div>
                @endif

                @if($approvedReviews->count() > 0)
                    <div class="mt-4 max-h-40 overflow-y-auto space-y-2">
                        @foreach($approvedReviews->take(4) as $review)
                            <div class="rounded-2xl bg-slate-50 border border-slate-100 p-3">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="font-black text-slate-800">{{ $review->user->nama ?? 'Pembaca' }}</p>
                                    <p class="text-sm font-black text-amber-600">{{ $review->rating }}/5</p>
                                </div>
                                <p class="mt-1 text-sm font-semibold text-slate-600">{{ $review->review ?: 'Tanpa ulasan tertulis.' }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($canRate)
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
                            {{ $myRating ? 'Kirim Ulang Rating' : 'Kirim Rating' }}
                        </button>
                    </form>
                @else
                    <div class="mt-5 rounded-2xl bg-cyan-50 border border-cyan-100 p-4 text-cyan-800 font-bold">
                        Selesaikan peminjaman dan tunggu pengembalian diterima admin/petugas sebelum memberi rating.
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="sm:col-span-2 xl:col-span-3 2xl:col-span-4 aurora-card rounded-[28px] p-12 text-center">
            <i class="fa-solid fa-book-open text-5xl text-cyan-500"></i>
            <h3 class="mt-5 text-2xl font-black text-slate-900">Belum ada buku</h3>
            <p class="mt-2 text-slate-500 font-semibold">Tambahkan buku dari halaman admin agar tampil di katalog.</p>
        </div>
    @endforelse
</section>
@endsection

@push('scripts')
<script>
    function openRatingModal(id) {
        document.getElementById(id)?.classList.add('show');
    }

    function closeRatingModal(id) {
        document.getElementById(id)?.classList.remove('show');
    }
</script>
@endpush
