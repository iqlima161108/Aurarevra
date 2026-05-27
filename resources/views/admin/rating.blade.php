@extends('layouts.admin')

@section('title', 'Rating')
@section('page_title', 'Kelola Rating')

@section('content')
<section class="aurora-panel rounded-[28px] p-6 md:p-8 mb-6">
    <p class="text-sm font-black uppercase tracking-[.18em] text-yellow-300">Ulasan user</p>
    <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Kelola Rating</h2>
    <p class="mt-3 max-w-3xl text-slate-300 font-semibold">
        Admin dapat memperbaiki atau menghapus rating dan ulasan yang diketik user.
    </p>
</section>

<section class="grid grid-cols-1 xl:grid-cols-2 gap-5">
    @forelse($ratings as $rating)
        <article class="aurora-panel rounded-[24px] p-5">
            <div class="flex gap-4">
                <img src="{{ $rating->book?->cover_url }}" alt="{{ $rating->book?->judul }}" class="w-20 h-28 rounded-2xl object-contain bg-slate-900 p-1">
                <div class="min-w-0 flex-1">
                    <h3 class="text-xl font-black truncate">{{ $rating->book->judul ?? 'Buku dihapus' }}</h3>
                    <p class="text-sm font-bold text-cyan-200">{{ $rating->user->nama ?? 'User dihapus' }}</p>
                    <p class="mt-2 text-xs text-slate-400">{{ optional($rating->created_at)->format('d M Y H:i') }}</p>
                </div>
            </div>

            <form action="{{ route('admin.rating.update', $rating) }}" method="POST" class="mt-5 space-y-3">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-5 gap-2">
                    @for($i = 1; $i <= 5; $i++)
                        <label class="cursor-pointer">
                            <input type="radio" name="rating" value="{{ $i }}" class="peer sr-only" {{ (int) $rating->rating === $i ? 'checked' : '' }}>
                            <span class="block rounded-xl bg-white/10 border border-white/10 px-2 py-2 text-center font-black text-slate-300 peer-checked:bg-yellow-400 peer-checked:text-slate-950">
                                {{ $i }}
                            </span>
                        </label>
                    @endfor
                </div>
                <textarea name="review" rows="3" class="w-full rounded-2xl bg-white/10 border border-white/10 p-4 text-white outline-none focus:border-yellow-300">{{ $rating->review }}</textarea>
                <button class="w-full rounded-2xl bg-yellow-400 px-4 py-3 font-black text-slate-950 hover:bg-yellow-300 transition">
                    Simpan
                </button>
            </form>

            <form action="{{ route('admin.rating.destroy', $rating) }}" method="POST" onsubmit="return confirm('Hapus rating ini?')" class="mt-2">
                @csrf
                @method('DELETE')
                <button class="w-full rounded-2xl bg-red-500 px-4 py-3 font-black text-white hover:bg-red-600 transition">
                    Hapus
                </button>
            </form>
        </article>
    @empty
        <div class="xl:col-span-2 aurora-panel rounded-[28px] p-12 text-center text-slate-400 font-bold">
            Belum ada rating user.
        </div>
    @endforelse
</section>
@endsection
