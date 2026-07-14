@extends('layouts.app')

@section('judul', 'Detail Produk')

@section('konten')

<h2>Detail Produk</h2>
<hr>

<h3>Produk Terkait</h3>

@forelse($terkait as $p)

<x-kartu-produk :produk="$p"/>

@empty

<p>Tidak ada produk terkait.</p>

@endforelse

<p>Nama : {{ $produk['nama'] }}</p>

<p>Kategori : {{ $produk['kategori'] }}</p>

<p>
    Harga : Rp {{ number_format($produk['harga'], 0, ',', '.') }}
</p>

@if($produk['stok'] > 0)
    <p style="color:green;">Stok Tersedia</p>
@else
    <p style="color:red;">Stok Habis</p>
@endif

<br>

<a href="{{ route('produk.index') }}">
    Kembali ke daftar produk
</a>

<br><br>

<a href="{{ route('beranda') }}">
    Kembali ke Beranda
</a>

@endsection