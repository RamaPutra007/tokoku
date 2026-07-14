<nav>
    <ul>
        <li><a href="{{ route('beranda') }}">Beranda</a></li>
        <li><a href="{{ route('produk.index') }}">Produk</a></li>
        <li><a href="{{ route('tentang') }}">Tentang</a></li>
    </ul>

    @php
        $kategori = ['laptop','aksesoris', 'keyboard'];
    @endphp

    @foreach ($kategori as $k)
    <a href="{{ route('kategori.show', strtolower($k)) }}">
        {{ $k }}
    </a>
        
    @endforeach
</nav>
<hr>