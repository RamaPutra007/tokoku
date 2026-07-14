<h2>Daftar Produk</h2>

@foreach($produk as $p)
<div style="border:1px solid #000;padding:10px;margin:10px;width:200px">
    <h3>{{ $p['nama'] }}</h3>
    <p>{{ $p['harga'] }}</p>

    <a href="{{ route('produk.show', $p['id']) }}">
        Detail
    </a>
</div>
@endforeach

<br>
<a href="{{ route('beranda') }}">kembali ke beranda</a>