<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdukController extends Controller
{
    private $produk = [
        1 => [
            'id' => 1,
            'nama' => 'Asus Laptop',
            'harga' => 10000,
            'deskripsi' => 'Deskripsi produk 1'
        ],
        2 => [
            'id' => 2,
            'nama' => 'Logitech Mouse',
            'harga' => 20000,
            'deskripsi' => 'Deskripsi produk 2'
        ],
        3 => [
            'id' => 3,
            'nama' => 'Logitech Keyboard',
            'harga' => 30000,
            'deskripsi' => 'Deskripsi produk 3'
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
        return view('produk.show', [
            'produk' => $this->produk[$id]
        ]);
    }
}
