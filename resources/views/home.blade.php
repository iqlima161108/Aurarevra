@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC]">
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-8">
                <a href="/" class="text-2xl font-black tracking-tighter text-indigo-600 uppercase">
                    Aurarevra
                </a>
                <nav class="hidden md:flex gap-6 text-sm font-medium text-gray-500">
                    <a href="#" class="hover:text-indigo-600 transition">Katalog</a>
                    <a href="#" class="hover:text-indigo-600 transition">Kategori</a>
                    <a href="{{ route('riwayat') }}" class="hover:text-indigo-600 transition">Riwayat</a>
                </nav>
            </div>
            
            <div class="flex items-center gap-3 bg-gray-50 px-3 py-1.5 rounded-full border border-gray-100">
                <p class="text-xs font-bold text-gray-400 ml-2 uppercase tracking-widest">Member</p>
                <div class="h-8 w-8 bg-indigo-600 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-lg shadow-indigo-200">
                    {{ substr(Auth::user()->nama, 0, 1) }}
                </div>
                <span class="text-sm font-semibold text-gray-700 pr-2">{{ Auth::user()->nama }}</span>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-6 py-10">
        <section class="relative bg-indigo-600 rounded-[2rem] p-8 md:p-12 mb-12 overflow-hidden shadow-2xl shadow-indigo-100">
            <div class="relative z-10">
                <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                    Halo, {{ Auth::user()->nama }}!
                </h1>
                <p class="text-indigo-100 mb-8 max-w-md">Mau baca apa hari ini? Temukan koleksi terbaik di Aurarevra.</p>
                
                <div class="relative max-w-xl">
                    <input type="text" 
                        class="w-full bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl py-4 px-12 text-white placeholder-white/60 focus:bg-white focus:text-gray-900 focus:outline-none transition-all" 
                        placeholder="Cari judul, penulis, atau ISBN...">
                    <svg class="w-5 h-5 absolute left-4 top-4 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>
            <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        </section>

        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900">Koleksi Terbaru</h2>
                <div class="h-1 w-12 bg-indigo-600 rounded-full mt-2"></div>
            </div>
            <button class="text-sm font-bold text-indigo-600 hover:underline">LIHAT SEMUA</button>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
            @forelse($books ?? [] as $book)
            <div class="group cursor-pointer">
                <div class="relative aspect-[3/4] rounded-2xl overflow-hidden shadow-sm group-hover:shadow-xl group-hover:-translate-y-2 transition-all duration-300 mb-4">
                    <img src="{{ asset('storage/'.$book->cover) }}" class="w-full h-full object-contain bg-slate-100 p-2">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                        <button class="bg-white text-gray-900 p-2 rounded-lg font-bold text-xs uppercase tracking-tighter">Detail</button>
                        <button class="bg-indigo-600 text-white p-2 rounded-lg font-bold text-xs uppercase tracking-tighter">Pinjam</button>
                    </div>
                    <span class="absolute top-3 left-3 bg-white/90 backdrop-blur px-2 py-1 rounded-md text-[10px] font-black uppercase text-indigo-600">
                        {{ $book->category->name ?? 'Buku' }}
                    </span>
                </div>
                <h3 class="font-bold text-gray-900 leading-tight group-hover:text-indigo-600 transition">{{ $book->title }}</h3>
                <p class="text-xs text-gray-400 mt-1 font-medium">{{ $book->author }}</p>
            </div>
            @empty
            <div class="col-span-full py-32 text-center bg-white rounded-[2rem] border-2 border-dashed border-gray-100">
                <div class="bg-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h3 class="text-gray-400 font-bold italic">Belum ada koleksi buku yang tersedia di Aurarevra.</h3>
            </div>
            @endforelse
        </div>
    </main>
</div>
@endsection
