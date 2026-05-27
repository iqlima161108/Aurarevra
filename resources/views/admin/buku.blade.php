@extends('layouts.admin')

@section('title', 'Data Buku')
@section('page_title', 'Data Buku')

@section('content')
<section class="aurora-panel rounded-[28px] p-6 md:p-8 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-cyan-300">Inventori Aurarevra</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Data Buku</h2>
            <p class="mt-3 max-w-3xl text-slate-300 font-semibold">
                Tambahkan buku, atur stok, dan hapus data buku yang tidak dipakai lagi.
            </p>
        </div>

        <div class="grid grid-cols-3 gap-3 min-w-[260px]">
            <div class="rounded-2xl bg-white/10 border border-white/10 p-4 text-center">
                <p class="text-2xl font-black">{{ $books->count() }}</p>
                <p class="text-xs font-black text-slate-400 uppercase">Judul</p>
            </div>
            <div class="rounded-2xl bg-white/10 border border-white/10 p-4 text-center">
                <p class="text-2xl font-black text-emerald-200">{{ $books->sum('stok') }}</p>
                <p class="text-xs font-black text-slate-400 uppercase">Stok</p>
            </div>
            <div class="rounded-2xl bg-white/10 border border-white/10 p-4 text-center">
                <p class="text-2xl font-black text-amber-200">{{ $books->where('stok', '<=', 3)->count() }}</p>
                <p class="text-xs font-black text-slate-400 uppercase">Menipis</p>
            </div>
        </div>
    </div>
</section>

<section class="grid grid-cols-1 xl:grid-cols-[.9fr_1.1fr] gap-6">
    <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data" class="aurora-panel rounded-[28px] p-6 h-max">
        @csrf
        <h3 class="text-2xl font-black">Tambah Buku</h3>
        <p class="mt-1 text-sm text-slate-400 font-semibold">Isi data buku baru sesuai katalog Aurarevra.</p>

        <div class="mt-6 space-y-4">
            <label class="block">
                <span class="block mb-2 text-xs font-black uppercase tracking-[.14em] text-slate-400">Nama Buku</span>
                <input type="text" name="judul" value="{{ old('judul') }}" required class="w-full rounded-2xl bg-white/10 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 outline-none focus:border-cyan-300">
            </label>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <label class="block">
                    <span class="block mb-2 text-xs font-black uppercase tracking-[.14em] text-slate-400">Nama Penulis</span>
                    <input type="text" name="penulis" value="{{ old('penulis') }}" required class="w-full rounded-2xl bg-white/10 border border-white/10 px-4 py-3 text-white outline-none focus:border-cyan-300">
                </label>
                <label class="block">
                    <span class="block mb-2 text-xs font-black uppercase tracking-[.14em] text-slate-400">Nama Penerbit</span>
                    <input type="text" name="penerbit" value="{{ old('penerbit') }}" required class="w-full rounded-2xl bg-white/10 border border-white/10 px-4 py-3 text-white outline-none focus:border-cyan-300">
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <label class="block">
                    <span class="block mb-2 text-xs font-black uppercase tracking-[.14em] text-slate-400">Tahun Terbit</span>
                    <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', now()->year) }}" min="1900" max="{{ now()->year }}" required class="w-full rounded-2xl bg-white/10 border border-white/10 px-4 py-3 text-white outline-none focus:border-cyan-300">
                </label>
                <label class="block">
                    <span class="block mb-2 text-xs font-black uppercase tracking-[.14em] text-slate-400">Stok Buku</span>
                    <input type="number" name="stok" value="{{ old('stok', 1) }}" min="0" required class="w-full rounded-2xl bg-white/10 border border-white/10 px-4 py-3 text-white outline-none focus:border-cyan-300">
                </label>
            </div>

            <label class="block">
                <span class="block mb-2 text-xs font-black uppercase tracking-[.14em] text-slate-400">Foto Buku</span>
                <input type="file" name="cover" accept="image/*" class="w-full rounded-2xl bg-white/10 border border-white/10 px-4 py-3 text-slate-200 file:mr-4 file:rounded-xl file:border-0 file:bg-cyan-500 file:px-4 file:py-2 file:text-white file:font-black">
            </label>

            <label class="block">
                <span class="block mb-2 text-xs font-black uppercase tracking-[.14em] text-slate-400">Deskripsi</span>
                <textarea name="deskripsi" rows="4" class="w-full rounded-2xl bg-white/10 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 outline-none focus:border-cyan-300">{{ old('deskripsi') }}</textarea>
            </label>

            <label class="block">
                <span class="block mb-2 text-xs font-black uppercase tracking-[.14em] text-slate-400">Isi Bacaan Digital</span>
                <textarea name="isi_buku" rows="8" class="w-full rounded-2xl bg-white/10 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 outline-none focus:border-cyan-300">{{ old('isi_buku') }}</textarea>
            </label>

            @if($errors->any())
                <div class="rounded-2xl bg-red-500/10 border border-red-400/30 p-4 text-red-100 font-bold">
                    {{ $errors->first() }}
                </div>
            @endif

            <button class="w-full rounded-2xl bg-cyan-500 px-5 py-3.5 font-black hover:bg-cyan-600 transition">
                <i class="fa-solid fa-plus mr-2"></i>
                Tambah Buku
            </button>
        </div>
    </form>

    <section class="aurora-panel rounded-[28px] p-5 overflow-x-auto">
        <table class="w-full min-w-[920px] text-left">
            <thead>
                <tr class="border-b border-white/10 text-xs uppercase tracking-[.18em] text-slate-400">
                    <th class="p-4">Foto</th>
                    <th class="p-4">Nama Buku</th>
                    <th class="p-4">Penulis</th>
                    <th class="p-4">Penerbit</th>
                    <th class="p-4">Tahun</th>
                    <th class="p-4">Stok</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($books as $book)
                    <tr class="hover:bg-white/5 transition">
                        <td class="p-4">
                            <img src="{{ $book->cover_url }}" alt="{{ $book->judul }}" class="w-14 h-20 rounded-xl object-contain bg-slate-900 p-1">
                        </td>
                        <td class="p-4">
                            <p class="font-black">{{ $book->judul }}</p>
                            <p class="text-xs text-amber-200 font-black mt-1">
                                <i class="fa-solid fa-star"></i>
                                {{ number_format($book->rating_rata_rata, 1) }}/5
                            </p>
                        </td>
                        <td class="p-4 text-slate-300 font-bold">{{ $book->penulis }}</td>
                        <td class="p-4 text-slate-300">{{ $book->penerbit }}</td>
                        <td class="p-4 text-slate-300">{{ $book->tahun_terbit }}</td>
                        <td class="p-4">
                            <span class="rounded-full px-3 py-1 font-black {{ $book->stok > 0 ? 'bg-emerald-400/15 text-emerald-200' : 'bg-red-400/15 text-red-200' }}">
                                {{ $book->stok }}
                            </span>
                        </td>
                        <td class="p-4">
                            <form action="{{ route('admin.buku.destroy', $book) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="mx-auto flex items-center gap-2 rounded-xl bg-red-500 px-4 py-2 text-sm font-black hover:bg-red-600 transition">
                                    <i class="fa-solid fa-trash"></i>
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-12 text-center text-slate-400 font-bold">Belum ada data buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</section>
@endsection
