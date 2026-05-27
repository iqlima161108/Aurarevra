@extends('layouts.admin')

@section('title', 'Data User')
@section('page_title', 'Data User')

@section('content')
<section class="aurora-panel rounded-[28px] p-6 md:p-8 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5">
        <div>
            <p class="text-sm font-black uppercase tracking-[.18em] text-violet-300">Akun Aurarevra</p>
            <h2 class="mt-2 text-4xl md:text-5xl font-black gradient-text">Kelola User & Petugas</h2>
            <p class="mt-3 max-w-3xl text-slate-300 font-semibold">
                Admin dapat menambahkan user, petugas, atau admin, serta memperbarui data akun yang terdaftar.
            </p>
        </div>
    </div>
</section>

<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <div class="aurora-panel rounded-[24px] p-5">
        <div class="w-12 h-12 rounded-2xl bg-cyan-400/15 text-cyan-200 flex items-center justify-center text-xl">
            <i class="fa-solid fa-users"></i>
        </div>
        <p class="mt-5 text-4xl font-black">{{ $users->count() }}</p>
        <p class="text-sm font-bold text-slate-300">Total akun</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <div class="w-12 h-12 rounded-2xl bg-red-400/15 text-red-200 flex items-center justify-center text-xl">
            <i class="fa-solid fa-user-shield"></i>
        </div>
        <p class="mt-5 text-4xl font-black">{{ $users->where('role', 'admin')->count() }}</p>
        <p class="text-sm font-bold text-slate-300">Admin</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <div class="w-12 h-12 rounded-2xl bg-emerald-400/15 text-emerald-200 flex items-center justify-center text-xl">
            <i class="fa-solid fa-id-badge"></i>
        </div>
        <p class="mt-5 text-4xl font-black">{{ $users->where('role', 'petugas')->count() }}</p>
        <p class="text-sm font-bold text-slate-300">Petugas</p>
    </div>
    <div class="aurora-panel rounded-[24px] p-5">
        <div class="w-12 h-12 rounded-2xl bg-blue-400/15 text-blue-200 flex items-center justify-center text-xl">
            <i class="fa-solid fa-user"></i>
        </div>
        <p class="mt-5 text-4xl font-black">{{ $users->where('role', 'user')->count() }}</p>
        <p class="text-sm font-bold text-slate-300">User</p>
    </div>
</section>

<section class="grid grid-cols-1 xl:grid-cols-[.75fr_1.25fr] gap-6">
    <form action="{{ route('admin.user.store') }}" method="POST" class="aurora-panel rounded-[28px] p-6 h-max">
        @csrf
        <h3 class="text-2xl font-black">Tambah Akun</h3>
        <p class="mt-1 text-sm text-slate-400 font-semibold">Buat akun user, petugas, atau admin baru.</p>

        <div class="mt-6 space-y-4">
            <label class="block">
                <span class="block mb-2 text-xs font-black uppercase tracking-[.14em] text-slate-400">Nama</span>
                <input type="text" name="nama" value="{{ old('nama') }}" required class="w-full rounded-2xl bg-white/10 border border-white/10 px-4 py-3 text-white outline-none focus:border-cyan-300">
            </label>
            <label class="block">
                <span class="block mb-2 text-xs font-black uppercase tracking-[.14em] text-slate-400">Email</span>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-2xl bg-white/10 border border-white/10 px-4 py-3 text-white outline-none focus:border-cyan-300">
            </label>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <label class="block">
                    <span class="block mb-2 text-xs font-black uppercase tracking-[.14em] text-slate-400">Role</span>
                    <select name="role" required class="w-full rounded-2xl bg-slate-900 border border-white/10 px-4 py-3 text-white outline-none focus:border-cyan-300">
                        <option value="user">User</option>
                        <option value="petugas">Petugas</option>
                        <option value="admin">Admin</option>
                    </select>
                </label>
                <label class="block">
                    <span class="block mb-2 text-xs font-black uppercase tracking-[.14em] text-slate-400">Password</span>
                    <input type="password" name="password" required minlength="6" class="w-full rounded-2xl bg-white/10 border border-white/10 px-4 py-3 text-white outline-none focus:border-cyan-300">
                </label>
            </div>

            @if($errors->any())
                <div class="rounded-2xl bg-red-500/10 border border-red-400/30 p-4 text-red-100 font-bold">
                    {{ $errors->first() }}
                </div>
            @endif

            <button class="w-full rounded-2xl bg-cyan-500 px-5 py-3.5 font-black hover:bg-cyan-600 transition">
                <i class="fa-solid fa-plus mr-2"></i>
                Tambah Akun
            </button>
        </div>
    </form>

    <section class="aurora-panel rounded-[28px] overflow-hidden">
        <div class="p-6 border-b border-white/10">
            <h3 class="text-2xl font-black">Daftar Akun</h3>
            <p class="text-sm text-slate-300 font-semibold">Ubah data akun langsung dari tabel.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left">
                <thead>
                    <tr class="bg-white/5 text-xs uppercase tracking-[.18em] text-slate-400">
                        <th class="p-5">Akun</th>
                        <th class="p-5">Email</th>
                        <th class="p-5">Role</th>
                        <th class="p-5">Password Baru</th>
                        <th class="p-5">Tanggal</th>
                        <th class="p-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($users as $user)
                        <tr class="hover:bg-white/5 transition">
                            <td class="p-5">
                                <div class="flex items-center gap-4">
                                    @if($user->foto_url)
                                        <img src="{{ $user->foto_url }}" alt="{{ $user->nama }}" class="w-12 h-12 rounded-2xl object-cover bg-slate-900">
                                    @else
                                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-cyan-400 to-violet-600 flex items-center justify-center font-black">
                                            {{ strtoupper(substr($user->nama, 0, 1)) }}
                                        </div>
                                    @endif
                                    <input form="updateUser{{ $user->id }}" type="text" name="nama" value="{{ $user->nama }}" required class="w-48 rounded-2xl bg-white/10 border border-white/10 px-4 py-3 text-white font-bold outline-none focus:border-cyan-300">
                                </div>
                            </td>
                            <td class="p-5">
                                <input form="updateUser{{ $user->id }}" type="email" name="email" value="{{ $user->email }}" required class="w-60 rounded-2xl bg-white/10 border border-white/10 px-4 py-3 text-white font-bold outline-none focus:border-cyan-300">
                            </td>
                            <td class="p-5">
                                <select form="updateUser{{ $user->id }}" name="role" class="rounded-2xl bg-slate-900 border border-white/10 px-4 py-3 text-white font-bold outline-none focus:border-cyan-300">
                                    <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                                    <option value="petugas" {{ $user->role === 'petugas' ? 'selected' : '' }}>Petugas</option>
                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                            </td>
                            <td class="p-5">
                                <input form="updateUser{{ $user->id }}" type="password" name="password" placeholder="Kosongkan jika tetap" minlength="6" class="w-52 rounded-2xl bg-white/10 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 font-bold outline-none focus:border-cyan-300">
                            </td>
                            <td class="p-5 text-slate-300">{{ optional($user->created_at)->format('d M Y') }}</td>
                            <td class="p-5">
                                <form id="updateUser{{ $user->id }}" action="{{ route('admin.user.update', $user) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('PUT')
                                </form>
                                <div class="flex flex-wrap justify-center gap-2">
                                    <button form="updateUser{{ $user->id }}" class="rounded-xl bg-cyan-500 px-4 py-2 text-sm font-black hover:bg-cyan-600 transition">
                                        Simpan
                                    </button>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.user.destroy', $user) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-xl bg-red-500 px-4 py-2 text-sm font-black hover:bg-red-600 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="rounded-xl bg-white/10 px-4 py-2 text-sm font-black text-slate-300">Akun aktif</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-slate-400 font-bold">Belum ada akun.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</section>
@endsection
