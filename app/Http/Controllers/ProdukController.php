<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdukController extends Controller
{
    private $produk = [
        1 => [
            'id' => 1,
            'nama' => 'Asus Laptop',
            'kategori' => 'Laptop',
            'harga' => 10000,
            'deskripsi' => 'Deskripsi produk 1',
            'stok' => 10,
            'unggulan' => true
        ],
        2 => [
            'id' => 2,
            'nama' => 'Logitech Mouse',
            'kategori' => 'Aksesoris',
            'harga' => 20000,
            'deskripsi' => 'Deskripsi produk 2',
            'stok' => 5,
            'unggulan' => true
        ],
        3 => [
            'id' => 3,
            'nama' => 'Logitech Keyboard',
            'kategori' => 'Keyboard',
            'harga' => 30000,
            'deskripsi' => 'Deskripsi produk 3',
            'stok' => 1,
            'unggulan' => false
        ]
    ];

    public function index()
    {
        return view('produk.index', [
            'produk' => $this->produk
        ]);
    }

    public function show(string $id)
    {
        if (!isset($this->produk[$id])) {
            abort(404);
        }

        $produk = $this->produk[$id];

        $terkait = array_filter($this->produk, function ($p) use ($produk) {
            return $p['kategori'] == $produk['kategori']
                && $p['id'] != $produk['id'];
        });

        return view('produk.show', compact('produk', 'terkait'));
    }
}
