@extends('layouts.admin')

@section('title', 'Peraturan')
@section('page_title', 'Peraturan')

@section('content')
<section class="aurora-panel rounded-[28px] p-6 md:p-8 mb-6">
    <p class="text-sm font-black uppercase tracking-[.18em] text-lime-300">Standar layanan</p>
    <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Peraturan Aurarevra</h2>
    <p class="mt-3 max-w-3xl text-slate-300 font-semibold">
        Aturan ini menjaga alur peminjaman, pengembalian, stok, dan rating tetap rapi untuk semua role.
    </p>
</section>

<section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <article class="aurora-panel rounded-[28px] p-6">
        <div class="w-12 h-12 rounded-2xl bg-cyan-400/15 text-cyan-200 flex items-center justify-center text-xl">
            <i class="fa-solid fa-book-open-reader"></i>
        </div>
        <h3 class="mt-5 text-2xl font-black">Peminjaman</h3>
        <ul class="mt-4 space-y-3 text-slate-300 font-semibold">
            <li>Pengajuan user masuk dengan status menunggu.</li>
            <li>Stok buku berkurang hanya setelah admin atau petugas menyetujui.</li>
            <li>Jika stok habis saat disetujui, pengajuan otomatis ditolak dengan catatan.</li>
        </ul>
    </article>

    <article class="aurora-panel rounded-[28px] p-6">
        <div class="w-12 h-12 rounded-2xl bg-emerald-400/15 text-emerald-200 flex items-center justify-center text-xl">
            <i class="fa-solid fa-rotate-left"></i>
        </div>
        <h3 class="mt-5 text-2xl font-black">Pengembalian</h3>
        <ul class="mt-4 space-y-3 text-slate-300 font-semibold">
            <li>User mengajukan pengembalian dari halaman Pinjaman.</li>
            <li>Stok bertambah kembali setelah pengembalian diterima.</li>
            <li>Jika pengembalian ditolak, status buku tetap dipinjam sampai diajukan ulang.</li>
        </ul>
    </article>

    <article class="aurora-panel rounded-[28px] p-6">
        <div class="w-12 h-12 rounded-2xl bg-amber-400/15 text-amber-200 flex items-center justify-center text-xl">
            <i class="fa-solid fa-star"></i>
        </div>
        <h3 class="mt-5 text-2xl font-black">Rating</h3>
        <ul class="mt-4 space-y-3 text-slate-300 font-semibold">
            <li>User hanya bisa memberi rating setelah buku selesai dipinjam.</li>
            <li>Rating dapat diperbarui oleh user yang sama untuk buku yang sama.</li>
            <li>Rata-rata rating tampil di katalog, data buku, dan statistik.</li>
        </ul>
    </article>

    <article class="aurora-panel rounded-[28px] p-6">
        <div class="w-12 h-12 rounded-2xl bg-violet-400/15 text-violet-200 flex items-center justify-center text-xl">
            <i class="fa-solid fa-user-shield"></i>
        </div>
        <h3 class="mt-5 text-2xl font-black">Role</h3>
        <ul class="mt-4 space-y-3 text-slate-300 font-semibold">
            <li>Satu form login membedakan user, admin, dan petugas berdasarkan role akun.</li>
            <li>Sidebar setiap role menampilkan nama akun aktif dan tombol logout.</li>
            <li>Sidebar bisa discroll agar menu bawah tetap bisa dijangkau.</li>
        </ul>
    </article>
</section>
@endsection
