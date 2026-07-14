@extends('layouts.app')

@section('judul','404')

@section('konten')

<h1>404</h1>

<h3>Halaman Tidak Ditemukan</h3>

<p>Maaf, halaman yang Anda cari tidak tersedia.</p>

<a href="{{ route('beranda') }}">
Kembali ke Beranda
</a>

@endsection