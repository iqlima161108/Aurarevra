<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Rating;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index()
    {
        self::ensureDefaultBooks();

        $books = Buku::with('ratings')
            ->orderBy('judul')
            ->get();

        return view('admin.buku', compact('books'));
    }

    public function katalog(Request $request)
    {
        self::ensureDefaultBooks();

        $booksQuery = Buku::with(['ratings' => function ($query) {
            $query->where('status', 'disetujui')->with('user');
        }]);

        if ($request->filled('q')) {
            $keyword = $request->q;
            $booksQuery->where(function ($query) use ($keyword) {
                $query->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('penulis', 'like', "%{$keyword}%")
                    ->orWhere('penerbit', 'like', "%{$keyword}%");
            });
        }

        $books = $booksQuery->orderBy('judul')->get();
        $bookIds = $books->pluck('id_buku');

        $eligibleRatingBookIds = Peminjaman::where('user_id', Auth::id())
            ->where('status_peminjaman', 'dikembalikan')
            ->where('status_pengembalian', 'diterima')
            ->pluck('buku_id')
            ->unique();

        $readableBookIds = Peminjaman::where('user_id', Auth::id())
            ->where('status_peminjaman', 'dipinjam')
            ->pluck('buku_id')
            ->unique();

        $myRatings = Rating::where('user_id', Auth::id())
            ->whereIn('book_id', $bookIds)
            ->get()
            ->keyBy('book_id');

        return view('user.katalog', compact(
            'books',
            'eligibleRatingBookIds',
            'readableBookIds',
            'myRatings'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . now()->year,
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string|max:2000',
            'isi_buku' => 'nullable|string|max:30000',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('book-covers', 'public');
        }

        Buku::create($validated);

        return back()->with('success', 'Buku berhasil ditambahkan.');
    }

    public function destroy(Buku $buku)
    {
        if (
            $buku->cover
            && !str_starts_with($buku->cover, 'images/')
            && !str_starts_with($buku->cover, 'assets/')
            && !str_starts_with($buku->cover, 'http')
        ) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return back()->with('success', 'Buku berhasil dihapus.');
    }

    public function read(Buku $buku)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())
            ->where('buku_id', $buku->id_buku)
            ->where('status_peminjaman', 'dipinjam')
            ->latest('id_pinjam')
            ->first();

        if (!$peminjaman) {
            return redirect()
                ->route('katalog.buku')
                ->with('reading_required', 'Pinjam terlebih dahulu agar bisa membaca buku ini.')
                ->with('reading_book', $buku->judul);
        }

        return view('user.reader', compact('buku', 'peminjaman'));
    }

    public static function ensureDefaultBooks()
    {
        $stories = self::defaultBookStories();

        if (Buku::count() > 0) {
            if (Schema::hasColumn('buku', 'isi_buku')) {
                foreach ($stories as $title => $story) {
                    Buku::where('judul', $title)
                        ->where(function ($query) {
                            $query->whereNull('isi_buku')->orWhere('isi_buku', '');
                        })
                        ->update(['isi_buku' => $story]);
                }
            }

            return;
        }

        $books = [
            [
                'judul' => 'Mariposa',
                'penulis' => 'Luluk HF',
                'penerbit' => 'Coconut Books',
                'tahun_terbit' => 2018,
                'stok' => 8,
                'cover' => 'images/maripossa.jpeg',
                'deskripsi' => 'Kisah remaja tentang keberanian, usaha, dan cinta yang ringan dibaca.',
                'isi_buku' => $stories['Mariposa'],
            ],
            [
                'judul' => 'Hujan',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2016,
                'stok' => 6,
                'cover' => 'images/hujan.jpeg',
                'deskripsi' => 'Novel futuristik tentang kenangan, kehilangan, dan pilihan untuk melanjutkan hidup.',
                'isi_buku' => $stories['Hujan'],
            ],
            [
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2005,
                'stok' => 10,
                'cover' => 'images/laskar-pelangi.jpeg',
                'deskripsi' => 'Cerita perjuangan anak-anak Belitung dalam mengejar pendidikan dan mimpi.',
                'isi_buku' => $stories['Laskar Pelangi'],
            ],
            [
                'judul' => 'Dilan 1990',
                'penulis' => 'Pidi Baiq',
                'penerbit' => 'Pastel Books',
                'tahun_terbit' => 2014,
                'stok' => 7,
                'cover' => 'images/dilan.jpeg',
                'deskripsi' => 'Cerita Milea dan Dilan dengan suasana SMA Bandung yang hangat dan ikonik.',
                'isi_buku' => $stories['Dilan 1990'],
            ],
        ];

        foreach ($books as $book) {
            Buku::create($book);
        }
    }

    private static function defaultBookStories(): array
    {
        return [
            'Mariposa' => "Naskah baca digital Aurarevra\n\nDi sebuah kelas yang selalu ramai oleh target, lomba, dan candaan kecil, seorang siswi bernama Ara belajar bahwa hati yang kuat bukan hati yang selalu menang. Ia menyukai ilmu pengetahuan karena angka dan rumus terasa jujur: setiap hal punya sebab, setiap jawaban bisa dicari, dan setiap kesalahan bisa diperbaiki.\n\nNamun hidup tidak selalu seteratur halaman latihan. Ketika Ara masuk ke klub riset sekolah, ia bertemu Raka, siswa pendiam yang lebih nyaman berbicara lewat hasil kerja daripada kata-kata. Raka dikenal cerdas, tetapi sulit didekati. Ara, yang terbiasa berusaha sampai tuntas, mulai memahami bahwa kedekatan tidak bisa dipaksa seperti menyelesaikan soal.\n\nMereka ditugaskan membuat proyek tentang kupu-kupu malam dan perubahan cahaya kota. Dari perpustakaan, laboratorium, sampai halaman sekolah setelah hujan, Ara mengumpulkan catatan kecil tentang cara makhluk rapuh tetap menemukan arah. Raka diam-diam memperhatikan kegigihannya. Ia mulai datang lebih awal, membawakan buku referensi, dan menandai paragraf yang mungkin berguna.\n\nKonflik muncul ketika proyek mereka hampir gagal karena data hilang. Ara merasa semua usahanya runtuh, sementara Raka memilih diam karena takut salah bicara. Malam itu, di ruang baca yang lampunya mulai redup, Ara menyadari bahwa keberanian bukan hanya mengejar sesuatu, tetapi juga mengakui lelah. Raka akhirnya meminta maaf dan menawarkan untuk mengulang pengamatan dari awal.\n\nMereka bekerja lagi, kali ini dengan cara yang lebih tenang. Ara belajar memberi ruang, Raka belajar menyampaikan isi hati. Presentasi mereka tidak sempurna, tetapi jujur. Di akhir cerita, kupu-kupu yang mereka amati menjadi tanda sederhana: sesuatu yang terlihat ringan bisa bertahan karena terus bergerak, sedikit demi sedikit, menuju cahaya yang tepat.",
            'Hujan' => "Naskah baca digital Aurarevra\n\nKota itu selalu mengingat hujan. Setiap atap, jendela, dan halte menyimpan bunyi rintik yang berbeda. Laira tumbuh di masa ketika teknologi mampu menyimpan hampir semua hal, tetapi ia tetap percaya bahwa kenangan paling penting hidup di tempat yang tidak bisa disentuh mesin.\n\nSuatu sore, hujan besar memisahkan Laira dari banyak hal yang ia kenal. Dalam kekacauan itu, ia bertemu Nara, anak laki-laki yang menuntunnya melewati jalan yang dipenuhi air dan suara sirene. Mereka tidak langsung menjadi sahabat. Mereka hanya dua orang yang sama-sama takut, lalu memilih berjalan bersama.\n\nBertahun-tahun kemudian, dunia berubah menjadi lebih rapi dan dingin. Kereta melayang, gedung menjulang, dan semua orang membawa perangkat yang bisa mengatur jadwal hidup. Laira bekerja sebagai pengarsip memori kota. Tugasnya membaca catatan masa lalu agar orang-orang tidak mengulang luka yang sama. Tetapi setiap kali hujan turun, ia teringat pada Nara dan janji kecil yang pernah mereka buat: tetap menjadi manusia walau dunia semakin seperti mesin.\n\nKetika sebuah pusat teknologi menawarkan cara untuk menghapus kenangan yang menyakitkan, Laira tergoda. Ia lelah membawa kehilangan. Ia ingin bangun tanpa sesak. Namun sebelum mengambil keputusan, ia membuka arsip terakhir: rekaman suara hujan dari hari ketika ia dan Nara menolong anak-anak di stasiun bawah tanah.\n\nDari rekaman itu, Laira memahami bahwa rasa sakit bukan selalu musuh. Kadang ia adalah bukti bahwa sesuatu pernah sangat berarti. Ia memilih tidak menghapus semuanya. Ia hanya menata ulang cara mengingat. Hujan tetap turun, tetapi kali ini Laira tidak bersembunyi. Ia berdiri di depan jendela, menulis catatan baru untuk dirinya sendiri: masa depan tidak menuntut kita melupakan, hanya meminta kita melangkah dengan lebih lembut.",
            'Laskar Pelangi' => "Naskah baca digital Aurarevra\n\nDi sebuah desa pesisir, sekolah kecil berdiri dengan dinding yang sering berdebu dan halaman yang lebih sering dipakai untuk bermain daripada upacara. Bagi sebagian orang, sekolah itu terlalu sederhana untuk menyimpan mimpi besar. Bagi anak-anak di dalamnya, sekolah itu adalah gerbang menuju dunia yang belum pernah mereka lihat.\n\nAda Bima yang gemar bertanya mengapa langit berubah warna, Suri yang pandai menghitung uang belanja ibunya, Jaya yang selalu membawa buku lusuh di tas kain, dan beberapa teman lain yang datang dengan sandal berbeda-beda tetapi semangat yang sama. Guru mereka, Bu Ranti, percaya bahwa kecerdasan tidak selalu datang dengan fasilitas lengkap. Kadang ia muncul dari rasa ingin tahu yang tidak menyerah.\n\nSetiap hari mereka belajar dari apa yang ada. Kerang menjadi alat hitung, peta digambar di tanah, dan cerita rakyat dipakai untuk memahami keberanian. Ketika hujan membuat atap bocor, mereka memindahkan bangku sambil tertawa. Ketika lomba cerdas cermat diumumkan, mereka ragu karena sekolah lain punya buku baru dan ruang belajar bagus.\n\nBu Ranti tidak memberi janji kosong. Ia hanya berkata bahwa mereka boleh kalah, tetapi tidak boleh datang tanpa usaha. Maka sore-sore mereka dipenuhi latihan. Bima belajar menahan gugup, Suri menghafal sejarah lewat lagu, Jaya membaca keras-keras agar teman-temannya ikut paham. Mereka menemukan bahwa persahabatan adalah cara paling hangat untuk menambal kekurangan.\n\nPada hari lomba, mereka tidak menjadi yang paling mewah. Tetapi ketika pertanyaan terakhir muncul, jawaban mereka membuat ruangan hening, lalu bertepuk tangan. Mereka pulang membawa piala kecil dan keyakinan besar. Sekolah itu tetap sederhana, namun sejak hari itu anak-anak tahu: mimpi tidak selalu lahir dari tempat yang sempurna. Ia bisa tumbuh dari papan tulis retak, tangan yang saling membantu, dan guru yang tidak berhenti percaya.",
            'Dilan 1990' => "Naskah baca digital Aurarevra\n\nBandung pada tahun itu terasa seperti halaman buku harian yang wangi kertas baru. Jalanan dipenuhi suara sepeda motor, radio dari warung, dan tawa siswa yang pulang sekolah sambil membawa tas berat. Di antara semua itu, Mila pindah ke sekolah baru dan berusaha membaca suasana tanpa terlihat terlalu bingung.\n\nDi kelas, ia bertemu Dira, siswa yang dikenal santai, jenaka, dan sering membuat kalimat sederhana terdengar tidak biasa. Dira tidak mendekati Mila dengan cara ramai. Ia meninggalkan catatan kecil di sela buku perpustakaan, menanyakan apakah hari pertamanya baik-baik saja. Mila awalnya heran, lalu diam-diam menunggu catatan berikutnya.\n\nKisah mereka tumbuh di antara hal-hal kecil: berbagi payung ketika hujan turun mendadak, memilih buku puisi di rak paling atas, dan berjalan pulang melewati toko kaset. Dira punya cara melihat dunia yang membuat Mila tertawa, tetapi Mila juga melihat sisi rapuh di balik candanya. Ia menyimpan banyak takut, terutama takut tidak cukup baik untuk orang yang ia sayangi.\n\nSuatu hari, salah paham membuat mereka saling menjauh. Mila merasa Dira terlalu mudah menghindar, sementara Dira mengira diam adalah cara terbaik agar tidak melukai. Di perpustakaan sekolah, Mila menemukan catatan lama Dira tentang keberanian: bukan berani tampil gagah, tetapi berani menjelaskan perasaan dengan jujur.\n\nMereka akhirnya bicara di bangku halaman, di bawah pohon yang daunnya bergerak pelan. Tidak semua masalah selesai hari itu, tetapi mereka sepakat untuk tidak menjadikan gengsi sebagai tembok. Bandung tetap ramai, sekolah tetap penuh cerita, dan masa muda mereka berjalan dengan satu pelajaran: kadang yang paling dikenang bukan kata-kata besar, melainkan perhatian kecil yang datang tepat waktu.",
        ];
    }
}
