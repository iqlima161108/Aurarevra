@extends('layouts.app')

@section('title','Edit Buku')

@section('content')

<h2>✏️ Edit Buku</h2>

<form class="form">
    <input type="text" value="Buku Lama">
    <input type="text" value="Kategori">
    <button>Update</button>
</form>

@endsection