<div style="border:1px solid #000; padding:15px; margin:10px; width:250px;">

    <h3>{{ $produk['nama'] }}</h3>

    <p>Kategori : {{ $produk['kategori'] }}</p>

    <p>Harga : Rp {{ number_format($produk['harga'], 0, ',', '.') }}</p>

    @if($produk['stok'] > 0)

        <p style="color:green">Stok Tersedia</p>

        <a href="{{ route('produk.show', $produk['id']) }}">
            <button>Lihat Detail</button>
        </a>

    @else

        <p style="color:red">Stok Habis</p>

        <button disabled style="background-color:red; color:white;">
            Lihat Detail
        </button>

    @endif

</div>