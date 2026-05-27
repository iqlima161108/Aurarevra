@extends('layouts.app')

@section('title', 'Kontak')
@section('page_title', 'Kontak')

@section('content')
<section class="grid grid-cols-1 xl:grid-cols-[.85fr_1.15fr] gap-6">
    <div class="aurora-card rounded-[28px] p-6 md:p-8 h-max">
        <p class="text-sm font-black uppercase tracking-[.18em] text-green-700">Bantuan</p>
        <h2 class="mt-3 text-4xl md:text-5xl font-black gradient-text">Hubungi Kami</h2>
        <p class="mt-4 text-slate-600 font-semibold leading-relaxed">
            Ada kendala peminjaman, stok, atau akun? Kirim pesan dan tim perpustakaan akan membantu.
        </p>

        <div class="mt-8 space-y-4">
            <div class="rounded-2xl bg-white p-4 border border-slate-100 flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-cyan-100 text-cyan-700 flex items-center justify-center">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <div>
                    <h3 class="font-black text-slate-900">Alamat</h3>
                    <p class="text-slate-600 font-semibold">Jakarta, Indonesia</p>
                </div>
            </div>

            <div class="rounded-2xl bg-white p-4 border border-slate-100 flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <div>
                    <h3 class="font-black text-slate-900">Email</h3>
                    <p class="text-slate-600 font-semibold">support@aurarevra.com</p>
                </div>
            </div>

            <div class="rounded-2xl bg-white p-4 border border-slate-100 flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <div>
                    <h3 class="font-black text-slate-900">WhatsApp</h3>
                    <p class="text-slate-600 font-semibold">085717208260</p>
                </div>
            </div>
        </div>
    </div>

    <div class="aurora-card rounded-[28px] p-6 md:p-8">
        <h3 class="text-2xl font-black text-slate-900">Kirim Pesan</h3>
        <form action="{{ route('kontak.store') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <input type="text" name="nama" value="{{ old('nama', auth()->user()->nama ?? '') }}" class="w-full rounded-2xl bg-white border border-slate-200 px-5 py-4 font-bold text-slate-700 outline-none focus:border-cyan-400" placeholder="Nama" required>
            <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="w-full rounded-2xl bg-white border border-slate-200 px-5 py-4 font-bold text-slate-700 outline-none focus:border-cyan-400" placeholder="Email" required>
            <input type="text" name="subjek" value="{{ old('subjek') }}" class="w-full rounded-2xl bg-white border border-slate-200 px-5 py-4 font-bold text-slate-700 outline-none focus:border-cyan-400" placeholder="Subjek">
            <textarea name="pesan" rows="7" class="w-full rounded-2xl bg-white border border-slate-200 px-5 py-4 font-bold text-slate-700 outline-none focus:border-cyan-400 resize-none" placeholder="Tulis pesan..." required>{{ old('pesan') }}</textarea>
            <button type="submit" class="w-full rounded-2xl bg-slate-950 px-5 py-4 text-white font-black hover:bg-cyan-700 transition">
                Kirim Pesan
            </button>
        </form>
    </div>
</section>
@endsection
