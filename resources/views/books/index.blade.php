@extends('layouts.app')

@section('title','Buku')

@section('content')

<h2>📚 Koleksi Buku</h2>

<input type="text" id="search" placeholder="Cari buku..." class="search">

<div class="grid" id="bookList">

@for($i=1;$i<=6;$i++)
<div class="card" data-title="Buku {{$i}}" onclick="window.location='/books/{{$i}}'">
    <img src="https://source.unsplash.com/300x200/?book">
    <h3>Buku {{$i}}</h3>
    <p>Kategori</p>
</div>
@endfor

</div>

<style>
.search{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #ddd;
    margin-bottom:20px;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:15px;
    border-radius:15px;
    cursor:pointer;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card img{
    width:100%;
    border-radius:10px;
}
</style>

<script>
document.getElementById('search').addEventListener('keyup', function(){
    let val = this.value.toLowerCase();
    document.querySelectorAll('.card').forEach(c=>{
        let title = c.dataset.title.toLowerCase();
        c.style.display = title.includes(val) ? 'block':'none';
    });
});
</script>

@endsection