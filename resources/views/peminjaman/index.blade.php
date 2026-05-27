@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto py-10 px-6">

    <h2 class="text-3xl font-bold mb-6">📚 Daftar Peminjaman</h2>

    {{-- Popup Success --}}
    @if(session('success'))
        <div id="popupSuccess" class="fixed top-5 right-5 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 z-50">
            <span>✅ {{ session('success') }}</span>
        </div>

        <script>
            setTimeout(() => {
                const popup = document.getElementById('popupSuccess');
                if (popup) {
                    popup.style.transition = "all 0.5s ease";
                    popup.style.opacity = "0";
                    popup.style.transform = "translateY(-20px)";
                    setTimeout(() => popup.remove(), 500);
                }
            }, 2000); // hilang setelah 2 detik
        </script>
    @endif

    <div class="bg-white shadow rounded-xl overflow-hidden">

        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">No</th>
                    <th class="p-3 text-left">Judul</th>
                    <th class="p-3 text-left">Pinjam</th>
                    <th class="p-3 text-left">Kembali</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Denda</th>
                    <th class="p-3 text-left">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($peminjaman as $index => $item)

                @php
                    $today = \Carbon\Carbon::now();

                    $tglKembali = isset($item['tanggal_kembali'])
                        ? \Carbon\Carbon::parse($item['tanggal_kembali'])
                        : \Carbon\Carbon::now();

                    $isSelesai = isset($item['status']) && $item['status'] === 'selesai';

                    if ($isSelesai) {
                        $telat = 0;
                        $denda = 0;
                    } else {
                        $telat = $today->greaterThan($tglKembali)
                            ? $today->diffInDays($tglKembali)
                            : 0;

                        $denda = $telat * 1000;
                    }
                @endphp

                <tr class="border-t">
                    <td class="p-3">{{ $index + 1 }}</td>
                    <td class="p-3 font-semibold">{{ $item['judul_buku'] ?? '-' }}</td>
                    <td class="p-3">{{ $item['tanggal_pinjam'] ?? '-' }}</td>
                    <td class="p-3">{{ $item['tanggal_kembali'] ?? '-' }}</td>

                    <td class="p-3">
                        @if($isSelesai)
                            <span class="bg-gray-200 px-3 py-1 rounded-full">Selesai</span>
                        @elseif($telat > 0)
                            <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full">
                                Telat {{ $telat }} hari
                            </span>
                        @else
                            <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full">
                                Dipinjam
                            </span>
                        @endif
                    </td>

                    <td class="p-3">
                        <span class="{{ $denda > 0 ? 'text-red-600 font-bold' : 'text-gray-500' }}">
                            Rp {{ number_format($denda, 0, ',', '.') }}
                        </span>
                    </td>

                    <td class="p-3">
                        @if(!$isSelesai)
                            <form action="{{ route('peminjaman.kembalikan', $index) }}" method="POST">
                                @csrf
                                <button class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                                    Kembalikan
                                </button>
                            </form>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="7" class="text-center p-4 text-gray-500">
                        Belum ada peminjaman
                    </td>
                </tr>
            @endforelse

            </tbody>
        </table>

    </div>

</div>

@endsection