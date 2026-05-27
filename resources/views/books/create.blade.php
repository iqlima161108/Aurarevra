@extends('layouts.app')

@section('title','Tambah Buku')

@section('content')

<h2>➕ Tambah Buku</h2>

<form class="form">
    <input type="text" placeholder="Judul Buku">
    <input type="text" placeholder="Kategori">
    <button>Simpan</button>
</form>

<style>
.form{
    display:flex;
    flex-direction:column;
    gap:10px;
    width:300px;
}

.form input{
    padding:10px;
    border-radius:8px;
    border:1px solid #ddd;
}

.form button{
    padding:10px;
    background:#22c55e;
    color:white;
    border:none;
    border-radius:8px;
}
</style>

@endsection