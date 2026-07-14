@extends('layouts.app')

@section('judul','Kategori')

@section('konten')
    <h2>Daftar Produk Kategori : {{ ucfirst($slug) }}</h2>

    @forelse ($produk as $p)
        <x-kartu-produk :produk="$p" />
    @empty
        <p>Tidak ada produk untuk kategori ini.</p>
    @endforelse
@endsection