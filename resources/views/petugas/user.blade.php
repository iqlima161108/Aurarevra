@extends('layouts.petugas')

@section('title', 'Data User')
@section('page_title', 'Data User')

@section('content')
<section class="petugas-panel rounded-[28px] p-6 md:p-8 mb-6">
    <p class="text-sm font-black uppercase tracking-[.18em] text-blue-100">Akun sistem</p>
    <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Data User</h2>
    <p class="mt-3 max-w-3xl text-emerald-50/75 font-semibold">
        Petugas dapat melihat daftar akun untuk mencocokkan data peminjaman dan pengembalian.
    </p>
</section>

<section class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
    <div class="petugas-panel rounded-[24px] p-5">
        <p class="text-emerald-50/70 font-bold">Total Akun</p>
        <p class="mt-3 text-4xl font-black">{{ $users->count() }}</p>
    </div>
    <div class="petugas-panel rounded-[24px] p-5">
        <p class="text-emerald-50/70 font-bold">User</p>
        <p class="mt-3 text-4xl font-black text-blue-100">{{ $users->where('role', 'user')->count() }}</p>
    </div>
    <div class="petugas-panel rounded-[24px] p-5">
        <p class="text-emerald-50/70 font-bold">Petugas/Admin</p>
        <p class="mt-3 text-4xl font-black text-emerald-100">{{ $users->whereIn('role', ['petugas', 'admin'])->count() }}</p>
    </div>
</section>

<section class="petugas-panel rounded-[28px] overflow-hidden">
    <div class="p-6 border-b border-white/10">
        <h3 class="text-2xl font-black">Daftar Akun</h3>
        <p class="text-sm text-emerald-50/60 font-semibold">Nama akun mengikuti data login yang tersimpan.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left">
            <thead>
                <tr class="bg-white/5 text-xs uppercase tracking-[.18em] text-emerald-50/50">
                    <th class="p-5">No</th>
                    <th class="p-5">Nama</th>
                    <th class="p-5">Email</th>
                    <th class="p-5">Role</th>
                    <th class="p-5">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($users as $user)
                    <tr class="hover:bg-white/5 transition">
                        <td class="p-5 font-black">{{ $loop->iteration }}</td>
                        <td class="p-5">
                            <div class="flex items-center gap-4">
                                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-400 to-cyan-500 flex items-center justify-center font-black">
                                    {{ strtoupper(substr($user->nama, 0, 1)) }}
                                </div>
                                <p class="font-black">{{ $user->nama }}</p>
                            </div>
                        </td>
                        <td class="p-5 text-emerald-50/70">{{ $user->email }}</td>
                        <td class="p-5">
                            <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-black">{{ ucfirst($user->role) }}</span>
                        </td>
                        <td class="p-5 text-emerald-50/70">{{ optional($user->created_at)->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center text-emerald-50/55 font-bold">Belum ada akun.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
