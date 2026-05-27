@extends('layouts.admin')

@section('title', 'Pesan')
@section('page_title', 'Pesan')

@section('content')
<section class="aurora-panel rounded-[28px] p-6 md:p-8 mb-6">
    <p class="text-sm font-black uppercase tracking-[.18em] text-sky-300">Suara pengguna</p>
    <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Pesan & Ulasan</h2>
    <p class="mt-3 max-w-3xl text-slate-300 font-semibold">
        Pesan dari halaman kontak dan rating dari user masuk ke sini untuk dikelola admin.
    </p>
</section>

<section class="grid grid-cols-1 xl:grid-cols-[1fr_1fr] gap-6">
    <div class="aurora-panel rounded-[28px] p-6">
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h3 class="text-2xl font-black">Pesan Kontak</h3>
                <p class="text-sm text-slate-400 font-semibold">Pesan yang dikirim user dari halaman kontak.</p>
            </div>
            <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-black">{{ $contactMessages->count() }} pesan</span>
        </div>

        <div class="space-y-3 max-h-[760px] overflow-y-auto pr-1">
            @forelse($contactMessages as $message)
                <article class="rounded-2xl bg-white/10 border border-white/10 p-4">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h4 class="font-black">{{ $message->nama }}</h4>
                            <p class="text-sm text-cyan-200 font-bold">{{ $message->email }}</p>
                            <p class="mt-1 text-xs text-slate-400">{{ optional($message->created_at)->format('d M Y H:i') }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-black {{ $message->status === 'baru' ? 'bg-sky-400/15 text-sky-200' : 'bg-emerald-400/15 text-emerald-200' }}">
                            {{ ucfirst($message->status) }}
                        </span>
                    </div>
                    @if($message->subjek)
                        <p class="mt-3 font-black text-slate-100">{{ $message->subjek }}</p>
                    @endif
                    <p class="mt-2 text-slate-300 leading-relaxed">{{ $message->pesan }}</p>

                    @if($message->status === 'baru')
                        <form action="{{ route('admin.pesan.read', $message) }}" method="POST" class="mt-4">
                            @csrf
                            <button class="rounded-2xl bg-cyan-500 px-4 py-2 text-sm font-black hover:bg-cyan-600 transition">
                                Tandai Dibaca
                            </button>
                        </form>
                    @endif
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-white/15 p-10 text-center text-slate-400 font-bold">
                    Belum ada pesan kontak.
                </div>
            @endforelse
        </div>
    </div>

    <div class="space-y-6">
        <div class="aurora-panel rounded-[28px] p-6">
            <div class="flex items-center justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-2xl font-black">Ulasan Buku</h3>
                    <p class="text-sm text-slate-400 font-semibold">Setujui rating agar tampil di katalog user.</p>
                </div>
                <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-black">{{ $ratings->count() }} ulasan</span>
            </div>

            <div class="space-y-4 max-h-[760px] overflow-y-auto pr-1">
                @forelse($ratings as $rating)
                    <article class="rounded-2xl bg-white/10 border border-white/10 p-4">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h4 class="font-black">{{ $rating->user->nama ?? 'User dihapus' }}</h4>
                                <p class="text-sm text-cyan-200 font-bold">{{ $rating->book->judul ?? 'Buku dihapus' }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ optional($rating->created_at)->format('d M Y H:i') }}</p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-black {{ $rating->status === 'disetujui' ? 'bg-emerald-400/15 text-emerald-200' : ($rating->status === 'ditolak' ? 'bg-red-400/15 text-red-200' : 'bg-amber-400/15 text-amber-200') }}">
                                {{ ucfirst($rating->status) }}
                            </span>
                        </div>

                        <form action="{{ route('admin.rating.update', $rating) }}" method="POST" class="mt-4 space-y-3">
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
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                <button name="status" value="disetujui" class="rounded-2xl bg-emerald-500 px-4 py-3 font-black text-white hover:bg-emerald-600 transition">
                                    Terima
                                </button>
                                <button name="status" value="ditolak" class="rounded-2xl bg-red-500 px-4 py-3 font-black text-white hover:bg-red-600 transition">
                                    Tolak
                                </button>
                                <button name="status" value="menunggu" class="rounded-2xl bg-white/10 border border-white/10 px-4 py-3 font-black text-white hover:bg-white/15 transition">
                                    Simpan
                                </button>
                            </div>
                        </form>

                        <form action="{{ route('admin.rating.destroy', $rating) }}" method="POST" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button class="w-full rounded-2xl bg-red-500/10 border border-red-400/30 px-4 py-3 font-black text-red-200 hover:bg-red-500 hover:text-white transition">
                                Hapus Ulasan
                            </button>
                        </form>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-white/15 p-10 text-center text-slate-400 font-bold">
                        Belum ada ulasan dari user.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="aurora-panel rounded-[28px] p-6">
            <h3 class="text-2xl font-black">Catatan Proses</h3>
            <p class="text-sm text-slate-400 font-semibold mb-4">Catatan yang tersimpan saat proses ditolak atau diberi keterangan.</p>
            <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                @forelse($catatanAdmin as $item)
                    <article class="rounded-2xl bg-white/10 border border-white/10 p-4">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h4 class="font-black">{{ $item->user->nama ?? 'User dihapus' }}</h4>
                                <p class="text-sm text-cyan-200 font-bold">{{ $item->buku->judul ?? 'Buku dihapus' }}</p>
                            </div>
                            <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-black">
                                {{ $item->admin->nama ?? 'Admin' }}
                            </span>
                        </div>
                        <p class="mt-3 text-slate-300 leading-relaxed">{{ $item->catatan_admin }}</p>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-white/15 p-8 text-center text-slate-400 font-bold">
                        Belum ada catatan admin.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
