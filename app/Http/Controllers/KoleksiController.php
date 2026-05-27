<?php

namespace App\Http\Controllers;

use App\Models\Koleksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KoleksiController extends Controller
{
    // =========================
    // HALAMAN KOLEKSI
    // =========================
    public function index()
    {
        $koleksi = Koleksi::where('user_id', Auth::id())
                    ->latest()
                    ->get();

        return view('user.koleksi', compact('koleksi'));
    }

    // =========================
    // TAMBAH KOLEKSI
    // =========================
    public function tambah(Request $request)
    {
        $cek = Koleksi::where('user_id', Auth::id())
                ->where('judul', $request->judul)
                ->first();

        if(!$cek){

            Koleksi::create([
                'user_id' => Auth::id(),
                'judul' => $request->judul,
                'penulis' => $request->penulis,
                'genre' => $request->genre,
                'gambar' => $request->gambar,
            ]);

        }

        return redirect()
            ->back()
            ->with('success', 'Buku berhasil ditambahkan ke favorit.');
    }

    // =========================
    // HAPUS KOLEKSI
    // =========================
    public function hapus($id)
    {
        Koleksi::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return back();
    }
}
