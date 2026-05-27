<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function index()
    {
        return redirect()->route('katalog.buku');
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        Buku::findOrFail($id);

        $pernahSelesaiMeminjam = Peminjaman::where('user_id', Auth::id())
            ->where('buku_id', $id)
            ->where('status_peminjaman', 'dikembalikan')
            ->where('status_pengembalian', 'diterima')
            ->exists();

        if (!$pernahSelesaiMeminjam) {
            return back()->with('error', 'Rating hanya bisa diberikan setelah buku selesai dipinjam dan pengembaliannya diterima.');
        }

        Rating::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'book_id' => $id,
            ],
            [
                'rating' => $request->rating,
                'review' => $request->review,
                'status' => 'menunggu',
                'approved_by' => null,
                'approved_at' => null,
            ]
        );

        return back()->with('success', 'Rating kamu berhasil dikirim dan menunggu persetujuan admin.');
    }

    public function admin()
    {
        return redirect()->route('admin.pesan');
    }

    public function petugas()
    {
        abort(403);
    }

    public function update(Request $request, Rating $rating)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
            'status' => 'required|in:menunggu,disetujui,ditolak',
        ]);

        if ($validated['status'] === 'disetujui') {
            $validated['approved_by'] = Auth::id();
            $validated['approved_at'] = now();
        } else {
            $validated['approved_by'] = null;
            $validated['approved_at'] = null;
        }

        $rating->update($validated);

        return back()->with('success', 'Rating berhasil diperbarui.');
    }

    public function destroy(Rating $rating)
    {
        $rating->delete();

        return back()->with('success', 'Rating berhasil dihapus.');
    }
}
