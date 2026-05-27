<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/loans.css') }}">
</head>
<body>

<div class="container">

    <div class="header">
        <h2>📚 Data Peminjaman Buku</h2>
        <a href="#" class="btn-add">+ Pinjam Buku</a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama User</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loans as $index => $loan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $loan->user->nama }}</td>
                    <td>{{ $loan->book->title }}</td>
                    <td>{{ $loan->loan_date }}</td>
                    <td>{{ $loan->return_date }}</td>

                    <td>
                        @if($loan->status == 'dipinjam')
                            <span class="badge warning">Dipinjam</span>
                        @elseif($loan->status == 'kembali')
                            <span class="badge success">Kembali</span>
                        @else
                            <span class="badge danger">Terlambat</span>
                        @endif
                    </td>

                    <td>
                        <a href="#" class="btn-edit">Edit</a>
                        <a href="#" class="btn-delete">Hapus</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
