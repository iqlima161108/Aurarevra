@extends('layouts.app')

@section('title','Detail Buku')

@section('content')

<div class="detail">

    <img src="https://source.unsplash.com/400x300/?book">

    <div>
        <h2>📖 Buku {{ $id ?? 'Detail' }}</h2>
        <p>Buku ini sangat menarik untuk dibaca.</p>

        <form method="POST" action="/borrow">
            @csrf
            <input type="hidden" name="id" value="{{ $id ?? 1 }}">
            <input type="hidden" name="title" value="Buku {{ $id ?? 1 }}">

            <button class="btn">Pinjam Buku</button>
        </form>
    </div>

</div>

<style>
.detail{
    display:flex;
    gap:30px;
    align-items:center;
}

.detail img{
    width:300px;
    border-radius:15px;
}

.btn{
    margin-top:10px;
    padding:10px 20px;
    background:#3b82f6;
    color:white;
    border:none;
    border-radius:10px;
}
</style>

@endsection