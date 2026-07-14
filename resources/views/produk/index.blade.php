@extends('layouts.app')
@section('title','produk')
@section('konten')

<h2> semua produk</h2>

@foreach ($produk as $p)
    <x-kartu-produk :produk="$p" />
@endforeach
    
@endsection