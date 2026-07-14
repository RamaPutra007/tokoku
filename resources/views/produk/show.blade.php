<h2>Detail Produk</h2>

<p>Nama : {{ $produk['nama'] }}</p>

<p>Harga : {{ $produk['harga'] }}</p>

<a href="{{ route('produk.index') }}">
    Kembali ke daftar produk
</a>
<br>
<br>
<a href="{{ route('beranda') }}">kembali ke beranda</a>