@extends('layouts.app')

@section('title', 'Koleksi Buku')

@section('content')

<!-- 🔥 POPUP -->
<div id="popup" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-2xl shadow-xl w-96 text-center animate-scale">

        <h2 class="text-xl font-bold mb-2">📚 Pinjam Buku</h2>
        <p id="popup-text" class="text-gray-600 mb-4"></p>

        <form id="popup-form" method="POST">
            @csrf

            <input type="hidden" name="judul" id="popup-judul">

            <!-- 📅 PINJAM -->
            <div class="mb-3 text-left">
                <label class="text-sm font-medium">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" id="tgl_pinjam" required
                    class="w-full border rounded-lg px-3 py-2 mt-1">
            </div>

            <!-- 📅 KEMBALI -->
            <div class="mb-3 text-left">
                <label class="text-sm font-medium">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" id="tgl_kembali" required
                    class="w-full border rounded-lg px-3 py-2 mt-1">
            </div>

            <!-- ⏳ DURASI -->
            <div class="text-sm text-gray-500 mb-1">
                Lama Pinjam: <span id="durasi">0</span> hari
            </div>

            <!-- 💰 DENDA -->
            <div class="text-sm text-red-500 mb-4">
                Estimasi Denda: Rp <span id="denda">0</span>
            </div>

            <button type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                Konfirmasi Pinjam
            </button>
        </form>

        <button onclick="closePopup()" class="text-sm text-gray-400 mt-2">Batal</button>

    </div>
</div>

<!-- 🔥 GRID -->
<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">

@forelse($books as $book)
    <div class="book-card p-4 rounded-2xl shadow hover:shadow-xl transition duration-300">

        <div class="h-56 bg-gray-200 rounded-xl mb-3 overflow-hidden">
            <img src="https://via.placeholder.com/300x400" class="w-full h-full object-contain bg-slate-100 p-2">
        </div>

        <h3 class="font-bold text-lg">{{ $book->judul }}</h3>
        <p class="text-sm text-gray-500 mb-2">karya {{ $book->penulis }}</p>

        <button 
            onclick="openPopup('{{ $book->judul }}')" 
            class="w-full mt-3 bg-gradient-to-r from-blue-500 to-blue-700 text-white py-2 rounded-lg hover:scale-105 transition">
            📖 Pinjam Buku
        </button>

    </div>
@empty
    <p class="text-gray-500">Belum ada buku</p>
@endforelse

</div>

<!-- 🔥 ANIMASI -->
<style>
.animate-scale {
    animation: scaleUp 0.2s ease;
}
@keyframes scaleUp {
    from { transform: scale(0.8); opacity:0; }
    to { transform: scale(1); opacity:1; }
}
</style>

<!-- 🔥 SCRIPT PRO MAX -->
<script>

// BUKA POPUP
function openPopup(judul){
    let popup = document.getElementById('popup');
    popup.classList.remove('hidden');
    popup.classList.add('flex');

    document.getElementById('popup-text').innerText = 'Pinjam "' + judul + '" ?';
    document.getElementById('popup-judul').value = judul;

    // auto tanggal hari ini
    let today = new Date();
    let tgl1 = today.toISOString().split('T')[0];

    // auto +7 hari
    let kembali = new Date();
    kembali.setDate(today.getDate() + 7);
    let tgl2 = kembali.toISOString().split('T')[0];

    document.getElementById('tgl_pinjam').value = tgl1;
    document.getElementById('tgl_kembali').value = tgl2;

    hitung();

    document.getElementById('popup-form').action = "/peminjaman/store";
}

// TUTUP POPUP
function closePopup(){
    document.getElementById('popup').classList.add('hidden');
    document.getElementById('popup').classList.remove('flex');
}

// 🔥 HITUNG DURASI + DENDA
function hitung(){
    let p = document.getElementById('tgl_pinjam').value;
    let k = document.getElementById('tgl_kembali').value;

    if(!p || !k) return;

    let t1 = new Date(p);
    let t2 = new Date(k);

    let diff = (t2 - t1) / (1000*60*60*24);

    if(diff < 0) diff = 0;

    document.getElementById('durasi').innerText = diff;

    // aturan denda
    let denda = 0;
    if(diff > 7){
        denda = (diff - 7) * 2000;
    }

    document.getElementById('denda').innerText = denda;
}

// TRIGGER AUTO HITUNG
document.getElementById('tgl_pinjam').addEventListener('change', hitung);
document.getElementById('tgl_kembali').addEventListener('change', hitung);

// VALIDASI (ANTI ERROR)
document.getElementById('popup-form').addEventListener('submit', function(e){

    let pinjam = document.getElementById('tgl_pinjam').value;
    let kembali = document.getElementById('tgl_kembali').value;

    if(pinjam === "" || kembali === ""){
        e.preventDefault();
        alert("Tanggal harus diisi!");
        return;
    }

    if(kembali < pinjam){
        e.preventDefault();
        alert("Tanggal kembali tidak valid!");
        return;
    }
});

</script>

@endsection
