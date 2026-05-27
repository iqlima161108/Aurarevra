@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : (auth()->user()->role === 'petugas' ? 'layouts.petugas' : 'layouts.app'))

@section('title', 'Profil')
@section('page_title', 'Profil')

@section('content')
@php
    $role = $user->role ?? 'user';
    $isMember = $role === 'user';
    $panel = $role === 'petugas' ? 'petugas-panel' : ($role === 'admin' ? 'aurora-panel' : 'aurora-card');
    $accent = $role === 'petugas' ? 'text-emerald-200' : ($role === 'admin' ? 'text-cyan-300' : 'text-cyan-700');
    $titleText = $isMember ? 'text-slate-950' : 'text-white';
    $mutedText = $isMember ? 'text-slate-500' : 'text-slate-300';
    $labelText = $isMember ? 'text-slate-700' : 'text-slate-200';
    $inputClass = $isMember
        ? 'bg-white border-slate-200 text-slate-900 placeholder:text-slate-400 focus:border-cyan-400'
        : 'bg-white/10 border-white/10 text-white placeholder:text-slate-400 focus:border-cyan-300';
    $buttonClass = $role === 'petugas'
        ? 'bg-emerald-500 hover:bg-emerald-600 text-white'
        : ($role === 'admin' ? 'bg-cyan-500 hover:bg-cyan-600 text-white' : 'bg-slate-950 hover:bg-cyan-700 text-white');
    $fileClass = $role === 'petugas'
        ? 'file:bg-emerald-500'
        : ($role === 'admin' ? 'file:bg-cyan-500' : 'file:bg-slate-900');
    $initial = strtoupper(substr($user->nama ?? 'A', 0, 1));
    $photoUrl = $user->foto_url;
@endphp

<section class="{{ $panel }} rounded-[28px] p-6 md:p-8 mb-6">
    <p class="text-sm font-black uppercase tracking-[.18em] {{ $accent }}">Akun saya</p>
    <h2 class="mt-2 text-4xl md:text-5xl font-black {{ $isMember ? 'gradient-text' : 'gradient-text' }}">Profil</h2>
    <p class="mt-3 max-w-3xl {{ $mutedText }} font-semibold">
        Atur nama, email, dan foto yang tampil di halaman akun.
    </p>
</section>

@if($errors->any())
    <div class="{{ $panel }} mb-6 rounded-2xl p-4 text-red-500 font-bold">
        Mohon cek lagi data profilnya.
    </div>
@endif

<section class="grid grid-cols-1 xl:grid-cols-[.75fr_1.25fr] gap-6">
    <div class="{{ $panel }} rounded-[28px] p-6 md:p-8 text-center">
        <div class="relative mx-auto h-44 w-44">
            <img
                id="fotoPreview"
                src="{{ $photoUrl ?? '' }}"
                alt="{{ $user->nama }}"
                class="h-44 w-44 rounded-[28px] object-cover bg-slate-900 {{ $photoUrl ? '' : 'hidden' }}"
            >
            <div id="fotoFallback" class="h-44 w-44 rounded-[28px] bg-gradient-to-br from-cyan-500 via-blue-600 to-violet-600 flex items-center justify-center text-6xl font-black text-white {{ $photoUrl ? 'hidden' : '' }}">
                {{ $initial }}
            </div>
            <label for="foto" class="absolute -bottom-3 -right-3 h-12 w-12 rounded-2xl {{ $buttonClass }} shadow-xl flex items-center justify-center cursor-pointer transition">
                <i class="fa-solid fa-camera"></i>
                <span class="sr-only">Pilih foto</span>
            </label>
        </div>

        <h3 class="mt-7 text-2xl font-black {{ $titleText }}">{{ $user->nama }}</h3>
        <p class="mt-1 text-sm font-bold {{ $mutedText }}">{{ ucfirst($role) }}</p>

        @if($user->foto)
            <form action="{{ route('profile.photo.destroy') }}" method="POST" class="mt-6">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-red-400/30 bg-red-500/10 px-5 py-3 text-red-300 font-black hover:bg-red-500 hover:text-white transition">
                    <i class="fa-solid fa-trash"></i>
                    Hapus Foto
                </button>
            </form>
        @endif
    </div>

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="{{ $panel }} rounded-[28px] p-6 md:p-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="nama" class="block text-sm font-black mb-2 {{ $labelText }}">Nama</label>
                <input
                    id="nama"
                    type="text"
                    name="nama"
                    value="{{ old('nama', $user->nama) }}"
                    class="w-full rounded-2xl border px-4 py-3 font-bold outline-none transition {{ $inputClass }}"
                >
                @error('nama')
                    <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-black mb-2 {{ $labelText }}">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    class="w-full rounded-2xl border px-4 py-3 font-bold outline-none transition {{ $inputClass }}"
                >
                @error('email')
                    <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-5">
            <label for="foto" class="block text-sm font-black mb-2 {{ $labelText }}">Foto Profil</label>
            <input
                id="foto"
                type="file"
                name="foto"
                accept="image/*"
                class="w-full rounded-2xl border px-4 py-3 font-bold outline-none transition {{ $inputClass }} {{ $fileClass }} file:mr-4 file:rounded-xl file:border-0 file:px-4 file:py-2 file:text-white file:font-black"
            >
            @error('foto')
                <p class="mt-2 text-sm font-bold text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-7 flex flex-wrap gap-3">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-2xl px-6 py-3 font-black transition {{ $buttonClass }}">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Profil
            </button>
        </div>
    </form>
</section>
@endsection

@push('scripts')
<script>
    const fotoInput = document.getElementById('foto');
    const fotoPreview = document.getElementById('fotoPreview');
    const fotoFallback = document.getElementById('fotoFallback');

    if (fotoInput) {
        fotoInput.addEventListener('change', () => {
            const [file] = fotoInput.files;

            if (!file) {
                return;
            }

            fotoPreview.src = URL.createObjectURL(file);
            fotoPreview.classList.remove('hidden');
            fotoFallback.classList.add('hidden');
        });
    }
</script>
@endpush
