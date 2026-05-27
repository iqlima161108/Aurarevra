@extends('layouts.petugas')

@section('title', 'Pesan')
@section('page_title', 'Pesan')

@section('content')
<section class="petugas-panel rounded-[28px] p-6 md:p-8 mb-6">
    <p class="text-sm font-black uppercase tracking-[.18em] text-sky-100">Pesan user</p>
    <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Pesan Kontak</h2>
    <p class="mt-3 max-w-3xl text-emerald-50/75 font-semibold">
        Pesan yang dikirim user dari halaman kontak masuk ke sini agar petugas ikut bisa memantau.
    </p>
</section>

<section class="grid grid-cols-1 xl:grid-cols-[1fr_.85fr] gap-6">
    <div class="petugas-panel rounded-[28px] p-6">
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h3 class="text-2xl font-black">Pesan Masuk</h3>
                <p class="text-sm text-emerald-50/60 font-semibold">Tandai pesan ketika sudah dibaca.</p>
            </div>
            <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-black">{{ $contactMessages->count() }} pesan</span>
        </div>

        <div class="space-y-3 max-h-[760px] overflow-y-auto pr-1">
            @forelse($contactMessages as $message)
                <article class="rounded-2xl bg-white/10 border border-white/10 p-4">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h4 class="font-black">{{ $message->nama }}</h4>
                            <p class="text-sm text-cyan-100 font-bold">{{ $message->email }}</p>
                            <p class="mt-1 text-xs text-emerald-50/45">{{ optional($message->created_at)->format('d M Y H:i') }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-black {{ $message->status === 'baru' ? 'bg-sky-400/15 text-sky-100' : 'bg-emerald-400/15 text-emerald-100' }}">
                            {{ ucfirst($message->status) }}
                        </span>
                    </div>
                    @if($message->subjek)
                        <p class="mt-3 font-black text-emerald-50">{{ $message->subjek }}</p>
                    @endif
                    <p class="mt-2 text-emerald-50/75 leading-relaxed">{{ $message->pesan }}</p>

                    @if($message->status === 'baru')
                        <form action="{{ route('petugas.pesan.read', $message) }}" method="POST" class="mt-4">
                            @csrf
                            <button class="rounded-2xl bg-emerald-500 px-4 py-2 text-sm font-black hover:bg-emerald-600 transition">
                                Tandai Dibaca
                            </button>
                        </form>
                    @endif
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-white/15 p-10 text-center text-emerald-50/55 font-bold">
                    Belum ada pesan kontak.
                </div>
            @endforelse
        </div>
    </div>

    <div class="petugas-panel rounded-[28px] p-6">
        <h3 class="text-2xl font-black">Catatan Proses</h3>
        <p class="text-sm text-emerald-50/60 font-semibold mb-4">Catatan yang muncul dari proses peminjaman dan pengembalian.</p>
        <div class="space-y-3 max-h-[760px] overflow-y-auto pr-1">
            @forelse($catatanAdmin as $item)
                <article class="rounded-2xl bg-white/10 border border-white/10 p-4">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h4 class="font-black">{{ $item->user->nama ?? 'User dihapus' }}</h4>
                            <p class="text-sm text-cyan-100 font-bold">{{ $item->buku->judul ?? 'Buku dihapus' }}</p>
                        </div>
                        <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-black">
                            {{ $item->admin->nama ?? 'Admin/Petugas' }}
                        </span>
                    </div>
                    <p class="mt-3 text-emerald-50/75 leading-relaxed">{{ $item->catatan_admin }}</p>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-white/15 p-10 text-center text-emerald-50/55 font-bold">
                    Belum ada catatan proses.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
