@extends('layouts.petugas')

@section('title', 'Peraturan')
@section('page_title', 'Peraturan')

@section('content')
<section class="petugas-panel rounded-[28px] p-6 md:p-8 mb-6">
    <p class="text-sm font-black uppercase tracking-[.18em] text-pink-100">Panduan petugas</p>
    <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Peraturan Sirkulasi</h2>
    <p class="mt-3 max-w-3xl text-emerald-50/75 font-semibold">
        Ikuti alur ini agar stok, status peminjaman, dan rating user tetap sinkron.
    </p>
</section>

<section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <article class="petugas-panel rounded-[28px] p-6">
        <div class="w-12 h-12 rounded-2xl bg-emerald-400/15 text-emerald-100 flex items-center justify-center text-xl">
            <i class="fa-solid fa-check-double"></i>
        </div>
        <h3 class="mt-5 text-2xl font-black">Konfirmasi Pinjam</h3>
        <p class="mt-4 text-emerald-50/75 font-semibold leading-relaxed">
            Pastikan stok masih tersedia sebelum menyetujui. Saat disetujui, stok buku otomatis berkurang satu.
        </p>
    </article>

    <article class="petugas-panel rounded-[28px] p-6">
        <div class="w-12 h-12 rounded-2xl bg-cyan-400/15 text-cyan-100 flex items-center justify-center text-xl">
            <i class="fa-solid fa-rotate-left"></i>
        </div>
        <h3 class="mt-5 text-2xl font-black">Konfirmasi Kembali</h3>
        <p class="mt-4 text-emerald-50/75 font-semibold leading-relaxed">
            Terima pengembalian hanya setelah buku benar-benar kembali. Saat diterima, stok otomatis bertambah satu.
        </p>
    </article>

    <article class="petugas-panel rounded-[28px] p-6">
        <div class="w-12 h-12 rounded-2xl bg-amber-400/15 text-amber-100 flex items-center justify-center text-xl">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 class="mt-5 text-2xl font-black">Penolakan</h3>
        <p class="mt-4 text-emerald-50/75 font-semibold leading-relaxed">
            Penolakan tidak mengubah stok. User bisa melihat status dan catatan proses pada halaman pinjaman/riwayat.
        </p>
    </article>

    <article class="petugas-panel rounded-[28px] p-6">
        <div class="w-12 h-12 rounded-2xl bg-blue-400/15 text-blue-100 flex items-center justify-center text-xl">
            <i class="fa-solid fa-star"></i>
        </div>
        <h3 class="mt-5 text-2xl font-black">Rating User</h3>
        <p class="mt-4 text-emerald-50/75 font-semibold leading-relaxed">
            User baru bisa memberi rating setelah pengembalian diterima dan status peminjaman selesai.
        </p>
    </article>
</section>
@endsection
