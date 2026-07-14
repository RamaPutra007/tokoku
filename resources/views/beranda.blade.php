@extends('layouts.app')
@section('judul','Beranda')
@section('konten')

<h2> Produk Unggulan</h2>

@foreach ($unggulan as $p)
    <x-kartu-produk :produk="$p" />
@endforeach
@endsection