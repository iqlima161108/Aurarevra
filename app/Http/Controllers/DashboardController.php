<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Buku;
use App\Models\ContactMessage;
use App\Models\Koleksi;
use App\Models\Peminjaman;
use App\Models\Rating;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * DASHBOARD ADMIN
     */
    public function index()
    {
        BukuController::ensureDefaultBooks();

        $totalUser = User::count();
        $totalBuku = Buku::count();

        $totalPinjam = Peminjaman::where('status_peminjaman', 'dipinjam')->count();

        $totalKembali = Peminjaman::where('status_peminjaman', 'dikembalikan')->count();

        $terlambat = Peminjaman::where('status_peminjaman', 'dipinjam')
            ->whereDate('tgl_pengembalian', '<', now()->toDateString())
            ->get();

        $dataChart = Peminjaman::selectRaw('MONTH(tgl_peminjaman) as bulan, COUNT(*) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $menungguPinjam = Peminjaman::where('status_peminjaman', 'menunggu')->count();

        $menungguKembali = Peminjaman::where('status_pengembalian', 'menunggu')->count();

        $stokMenipis = Buku::where('stok', '<=', 3)->count();

        $aktivitasTerbaru = Peminjaman::with(['user', 'buku'])
            ->latest('id_pinjam')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalUser',
            'totalBuku',
            'totalPinjam',
            'totalKembali',
            'terlambat',
            'dataChart',
            'menungguPinjam',
            'menungguKembali',
            'stokMenipis',
            'aktivitasTerbaru'
        ));
    }

    public function statistik()
    {
        BukuController::ensureDefaultBooks();

        $totalUser = User::where('role', 'user')->count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalBuku = Buku::count();
        $totalStok = Buku::sum('stok');
        $totalPeminjaman = Peminjaman::count();
        $totalAktif = Peminjaman::where('status_peminjaman', 'dipinjam')->count();
        $totalMenunggu = Peminjaman::where('status_peminjaman', 'menunggu')
            ->orWhere('status_pengembalian', 'menunggu')
            ->count();
        $totalSelesai = Peminjaman::where('status_peminjaman', 'dikembalikan')->count();
        $totalDenda = Peminjaman::sum('denda_total');
        $dendaBelumLunas = Peminjaman::where('denda_total', '>', 0)
            ->where('status_denda', 'belum')
            ->sum('denda_total');

        $dataChart = Peminjaman::selectRaw('MONTH(tgl_peminjaman) as bulan, COUNT(*) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $dataPengembalian = Peminjaman::selectRaw('MONTH(tgl_dikembalikan) as bulan, COUNT(*) as total')
            ->whereNotNull('tgl_dikembalikan')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $bukuPopuler = Buku::withCount('peminjaman')
            ->withAvg(['ratings' => function ($query) {
                $query->where('status', 'disetujui');
            }], 'rating')
            ->orderByDesc('peminjaman_count')
            ->take(6)
            ->get();

        return view('admin.statistik', compact(
            'totalUser',
            'totalAdmin',
            'totalPetugas',
            'totalBuku',
            'totalStok',
            'totalPeminjaman',
            'totalAktif',
            'totalMenunggu',
            'totalSelesai',
            'totalDenda',
            'dendaBelumLunas',
            'dataChart',
            'dataPengembalian',
            'bukuPopuler'
        ));
    }

    public function pesan()
    {
        $ratings = Rating::with(['user', 'book', 'approver'])
            ->latest()
            ->get();

        $contactMessages = ContactMessage::with('user')
            ->latest()
            ->get();

        $catatanAdmin = Peminjaman::with(['user', 'buku', 'admin'])
            ->whereNotNull('catatan_admin')
            ->latest('id_pinjam')
            ->take(8)
            ->get();

        return view('admin.pesan', compact('ratings', 'contactMessages', 'catatanAdmin'));
    }

    public function adminLaporan()
    {
        return $this->laporanView('admin.laporan');
    }

    public function peraturan()
    {
        return view('admin.peraturan');
    }

    /**
     * DASHBOARD PETUGAS
     */
    public function petugasIndex()
    {
        BukuController::ensureDefaultBooks();

        $totalPinjam = Peminjaman::where('status_peminjaman', 'dipinjam')->count();

        $transaksiHariIni = Peminjaman::whereDate('tgl_peminjaman', now()->toDateString())->count();

        $menungguPinjam = Peminjaman::where('status_peminjaman', 'menunggu')->count();

        $menungguKembali = Peminjaman::where('status_pengembalian', 'menunggu')->count();

        $totalBuku = Buku::count();

        $peminjamanAktif = Peminjaman::with(['user', 'buku'])
            ->where('status_peminjaman', 'dipinjam')
            ->orderBy('id_pinjam', 'desc')
            ->take(10)
            ->get();

        return view('petugas.dashboard', compact(
            'totalPinjam',
            'transaksiHariIni',
            'menungguPinjam',
            'menungguKembali',
            'totalBuku',
            'peminjamanAktif'
        ));
    }

    public function petugasBuku()
    {
        BukuController::ensureDefaultBooks();

        $books = Buku::with('ratings')
            ->orderBy('judul')
            ->get();

        return view('petugas.buku', compact('books'));
    }

    public function petugasUser()
    {
        $users = User::latest()->get();

        return view('petugas.user', compact('users'));
    }

    public function petugasRiwayat()
    {
        $riwayat = Peminjaman::with(['user', 'buku', 'admin'])
            ->where(function ($query) {
                $query->whereIn('status_peminjaman', ['ditolak', 'dikembalikan'])
                    ->orWhere('status_pengembalian', 'diterima');
            })
            ->orderByDesc('id_pinjam')
            ->get();

        return view('petugas.riwayat', compact('riwayat'));
    }

    public function petugasPeraturan()
    {
        return view('petugas.peraturan');
    }

    public function petugasPesan()
    {
        $contactMessages = ContactMessage::with('user')
            ->latest()
            ->get();

        $catatanAdmin = Peminjaman::with(['user', 'buku', 'admin'])
            ->whereNotNull('catatan_admin')
            ->latest('id_pinjam')
            ->take(8)
            ->get();

        return view('petugas.pesan', compact('contactMessages', 'catatanAdmin'));
    }

    public function petugasLaporan()
    {
        return $this->laporanView('petugas.laporan');
    }

    /**
     * DASHBOARD USER
     */
    public function userIndex()
    {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if (Auth::user()->role === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }

        BukuController::ensureDefaultBooks();

        $bukuTerbaru = Buku::with('ratings')
            ->orderBy('id_buku', 'desc')
            ->take(5)
            ->get();

        $pinjamanSaya = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->where('status_peminjaman', 'dipinjam')
            ->get();

        $menungguKonfirmasi = Peminjaman::where('user_id', Auth::id())
            ->where(function ($query) {
                $query->where('status_peminjaman', 'menunggu')
                    ->orWhere('status_pengembalian', 'menunggu');
            })
            ->count();

        $totalKoleksi = Koleksi::where('user_id', Auth::id())->count();

        $totalRiwayat = Peminjaman::where('user_id', Auth::id())->count();

        return view('user.dashboard', compact(
            'bukuTerbaru',
            'pinjamanSaya',
            'menungguKonfirmasi',
            'totalKoleksi',
            'totalRiwayat'
        ));
    }

    private function laporanView(string $view)
    {
        BukuController::ensureDefaultBooks();

        $peminjaman = Peminjaman::with(['user', 'buku', 'admin'])
            ->orderByDesc('id_pinjam')
            ->get();

        $pengembalian = Peminjaman::with(['user', 'buku', 'admin'])
            ->where(function ($query) {
                $query->where('status_pengembalian', 'menunggu')
                    ->orWhere('status_peminjaman', 'dipinjam')
                    ->orWhere('status_peminjaman', 'dikembalikan');
            })
            ->orderByDesc('id_pinjam')
            ->get();

        $books = Buku::withCount('peminjaman')
            ->withAvg(['ratings' => function ($query) {
                $query->where('status', 'disetujui');
            }], 'rating')
            ->orderBy('judul')
            ->get();

        $ratings = Rating::with(['user', 'book'])
            ->where('status', 'disetujui')
            ->latest()
            ->get();

        $summary = [
            'total_buku' => Buku::count(),
            'total_user' => User::where('role', 'user')->count(),
            'total_peminjaman' => Peminjaman::count(),
            'menunggu_pinjam' => Peminjaman::where('status_peminjaman', 'menunggu')->count(),
            'menunggu_kembali' => Peminjaman::where('status_pengembalian', 'menunggu')->count(),
            'dipinjam' => Peminjaman::where('status_peminjaman', 'dipinjam')->count(),
            'dikembalikan' => Peminjaman::where('status_peminjaman', 'dikembalikan')->count(),
            'denda_belum_lunas' => Peminjaman::where('denda_total', '>', 0)
                ->where('status_denda', 'belum')
                ->sum('denda_total'),
        ];

        $dataChart = Peminjaman::selectRaw('MONTH(tgl_peminjaman) as bulan, COUNT(*) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $dataPengembalian = Peminjaman::selectRaw('MONTH(tgl_dikembalikan) as bulan, COUNT(*) as total')
            ->whereNotNull('tgl_dikembalikan')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        return view($view, compact(
            'peminjaman',
            'pengembalian',
            'books',
            'ratings',
            'summary',
            'dataChart',
            'dataPengembalian'
        ));
    }
}
