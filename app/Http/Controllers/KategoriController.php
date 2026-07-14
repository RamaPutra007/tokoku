<?php

namespace App\Http\Controllers;

class KategoriController extends Controller
{
    private $produk = [
        [
            'id' => 1,
            'nama' => 'Asus Laptop',
            'kategori' => 'Laptop',
            'harga' => 8750000,
            'stok' => 10,
        ],
        [
            'id' => 2,
            'nama' => 'Logitech Mouse',
            'kategori' => 'Aksesoris',
            'harga' => 250000,
            'stok' => 5,
        ],
        [
            'id' => 3,
            'nama' => 'Keyboard Mechanical',
            'kategori' => 'Keyboard',
            'harga' => 750000,
            'stok' => 0,
        ],
    ];

    public function show(string $slug)
    {
        $produk = array_filter($this->produk, function ($p) use ($slug) {
            return strtolower($p['kategori']) == strtolower($slug);
        });

        return view('kategori.show', compact('produk', 'slug'));
    }
}
