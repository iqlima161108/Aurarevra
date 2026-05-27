<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        return redirect()->route('riwayat');
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,id_buku',
            'tgl_peminjaman' => 'required|date|after_or_equal:today',
            'tgl_pengembalian' => 'required|date|after_or_equal:tgl_peminjaman',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku sedang habis.');
        }

        $sudahAda = Peminjaman::where('user_id', Auth::id())
            ->where('buku_id', $buku->id_buku)
            ->whereIn('status_peminjaman', ['menunggu', 'dipinjam'])
            ->first();

        if ($sudahAda) {
            return back()->with('error', 'Buku ini masih ada di daftar pinjaman kamu.');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'buku_id' => $buku->id_buku,
            'tgl_peminjaman' => $request->tgl_peminjaman,
            'tgl_pengembalian' => $request->tgl_pengembalian,
            'status_peminjaman' => 'menunggu',
            'status_pengembalian' => 'belum',
            'denda_per_hari' => Peminjaman::DENDA_PER_HARI,
            'status_denda' => 'lunas',
        ]);

        return redirect()
            ->route('riwayat')
            ->with('success', 'Pengajuan pinjam dikirim. Tunggu konfirmasi admin.');
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())
            ->where('id_pinjam', $id)
            ->firstOrFail();

        if ($peminjaman->status_peminjaman !== 'dipinjam') {
            return back()->with('error', 'Buku belum bisa diajukan untuk dikembalikan.');
        }

        if ($peminjaman->status_pengembalian === 'menunggu') {
            return back()->with('error', 'Pengembalian buku ini masih menunggu konfirmasi admin.');
        }

        $peminjaman->update([
            'status_pengembalian' => 'menunggu',
            'catatan_admin' => null,
        ]);

        return back()->with('success', 'Pengajuan pengembalian dikirim. Tunggu konfirmasi admin.');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::with('buku')->findOrFail($id);
        $user = Auth::user();

        abort_unless($user->role === 'admin' || $peminjaman->user_id === $user->id, 403);

        DB::transaction(function () use ($peminjaman) {
            if (
                $peminjaman->status_peminjaman === 'dipinjam'
                && $peminjaman->status_pengembalian !== 'diterima'
                && $peminjaman->buku
            ) {
                $peminjaman->buku->increment('stok');
            }

            $peminjaman->delete();
        });

        return back()->with('success', 'Data peminjaman berhasil dihapus.');
    }

    public function riwayat()
    {
        if (request()->routeIs('admin.*')) {
            $riwayat = Peminjaman::with(['user', 'buku', 'admin'])
                ->where(function ($query) {
                    $query->whereIn('status_peminjaman', ['ditolak', 'dikembalikan'])
                        ->orWhere('status_pengembalian', 'diterima');
                })
                ->orderByDesc('id_pinjam')
                ->get();

            return view('admin.riwayat', compact('riwayat'));
        }

        $riwayat = Peminjaman::with(['buku', 'admin'])
            ->where('user_id', Auth::id())
            ->orderByDesc('id_pinjam')
            ->get();

        return view('riwayat', compact('riwayat'));
    }

    public function admin()
    {
        $peminjaman = Peminjaman::with(['user', 'buku', 'admin'])
            ->orderByDesc('id_pinjam')
            ->get();

        return view('admin.peminjaman', compact('peminjaman'));
    }

    public function petugas()
    {
        $peminjaman = Peminjaman::with(['user', 'buku', 'admin'])
            ->orderByDesc('id_pinjam')
            ->get();

        return view('petugas.peminjaman', compact('peminjaman'));
    }

    public function struk(Peminjaman $peminjaman)
    {
        $peminjaman->load(['buku', 'user', 'admin']);

        abort_unless($peminjaman->user_id === Auth::id(), 403);
        abort_if(in_array($peminjaman->status_peminjaman, ['menunggu', 'ditolak'], true), 404);

        return view('user.struk', compact('peminjaman'));
    }

    public function approve(Peminjaman $peminjaman)
    {
        if ($peminjaman->status_peminjaman !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        DB::transaction(function () use ($peminjaman) {
            $buku = Buku::where('id_buku', $peminjaman->buku_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($buku->stok <= 0) {
                $peminjaman->update([
                    'status_peminjaman' => 'ditolak',
                    'admin_id' => Auth::id(),
                    'catatan_admin' => 'Stok buku habis.',
                ]);

                return;
            }

            $buku->decrement('stok');

            $peminjaman->update([
                'status_peminjaman' => 'dipinjam',
                'status_pengembalian' => 'belum',
                'admin_id' => Auth::id(),
                'catatan_admin' => null,
            ]);
        });

        return back()->with('success', 'Peminjaman disetujui dan stok buku dikurangi.');
    }

    public function reject(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status_peminjaman !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $peminjaman->update([
            'status_peminjaman' => 'ditolak',
            'admin_id' => Auth::id(),
            'catatan_admin' => $request->catatan_admin ?: 'Pengajuan ditolak admin.',
        ]);

        return back()->with('success', 'Pengajuan peminjaman ditolak.');
    }

    public function approveReturn(Peminjaman $peminjaman)
    {
        if (
            $peminjaman->status_peminjaman !== 'dipinjam'
            || $peminjaman->status_pengembalian !== 'menunggu'
        ) {
            return back()->with('error', 'Pengajuan pengembalian belum valid.');
        }

        DB::transaction(function () use ($peminjaman) {
            $buku = Buku::where('id_buku', $peminjaman->buku_id)
                ->lockForUpdate()
                ->firstOrFail();

            $buku->increment('stok');

            $peminjaman->update([
                'status_peminjaman' => 'dikembalikan',
                'status_pengembalian' => 'diterima',
                'tgl_dikembalikan' => now()->toDateString(),
                'admin_id' => Auth::id(),
                'telat_hari' => $peminjaman->hitungTelat(now()),
                'denda_total' => $peminjaman->hitungDenda(now()),
                'status_denda' => $peminjaman->hitungDenda(now()) > 0 ? 'belum' : 'lunas',
                'catatan_admin' => null,
            ]);
        });

        return back()->with('success', 'Pengembalian disetujui dan stok buku ditambah.');
    }

    public function rejectReturn(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status_pengembalian !== 'menunggu') {
            return back()->with('error', 'Pengajuan pengembalian belum valid.');
        }

        $peminjaman->update([
            'status_pengembalian' => 'ditolak',
            'admin_id' => Auth::id(),
            'catatan_admin' => $request->catatan_admin ?: 'Pengembalian ditolak admin.',
        ]);

        return back()->with('success', 'Pengajuan pengembalian ditolak.');
    }

    public function adminPengembalian()
    {
        $pengembalian = Peminjaman::with(['user', 'buku', 'admin'])
            ->where(function ($query) {
                $query->where('status_pengembalian', 'menunggu')
                    ->orWhere('status_peminjaman', 'dipinjam')
                    ->orWhere('status_peminjaman', 'dikembalikan');
            })
            ->orderByDesc('id_pinjam')
            ->get();

        return view('admin.pengembalian', compact('pengembalian'));
    }

    public function petugasPengembalian()
    {
        $pengembalian = Peminjaman::with(['user', 'buku', 'admin'])
            ->where(function ($query) {
                $query->where('status_pengembalian', 'menunggu')
                    ->orWhere('status_peminjaman', 'dipinjam')
                    ->orWhere('status_peminjaman', 'dikembalikan');
            })
            ->orderByDesc('id_pinjam')
            ->get();

        return view('petugas.pengembalian', compact('pengembalian'));
    }

    public function adminDenda()
    {
        $denda = Peminjaman::with(['user', 'buku', 'admin'])
            ->where(function ($query) {
                $query->where('denda_total', '>', 0)
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('status_peminjaman', 'dipinjam')
                            ->whereDate('tgl_pengembalian', '<', now()->toDateString());
                    });
            })
            ->orderByDesc('id_pinjam')
            ->get();

        return view('admin.denda', compact('denda'));
    }

    public function petugasDenda()
    {
        $denda = Peminjaman::with(['user', 'buku', 'admin'])
            ->where(function ($query) {
                $query->where('denda_total', '>', 0)
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('status_peminjaman', 'dipinjam')
                            ->whereDate('tgl_pengembalian', '<', now()->toDateString());
                    });
            })
            ->orderByDesc('id_pinjam')
            ->get();

        return view('petugas.denda', compact('denda'));
    }

    public function lunasiDenda(Peminjaman $peminjaman)
    {
        $peminjaman->update([
            'status_denda' => 'lunas',
            'admin_id' => Auth::id(),
        ]);

        return back()->with('success', 'Denda ditandai lunas.');
    }

    public function bebaskanDenda(Peminjaman $peminjaman)
    {
        $peminjaman->update([
            'status_denda' => 'dibebaskan',
            'admin_id' => Auth::id(),
        ]);

        return back()->with('success', 'Denda dibebaskan.');
    }
}
