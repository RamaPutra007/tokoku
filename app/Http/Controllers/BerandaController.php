<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index()
    {
        $produk = [
            [
                'id' => 1,
                'nama' => 'Asus Laptop',
                'kategori' => 'Laptop',
                'harga' => 10000,
                'stok' => 10,
                'unggulan' => true
            ],
            [
                'id' => 2,
                'nama' => 'Logitech Mouse',
                'kategori' => 'Aksesoris',
                'harga' => 20000,
                'stok' => 5,
                'unggulan' => true
            ],
            [
                'id' => 3,
                'nama' => 'Logitech Keyboard',
                'kategori' => 'Keyboard',
                'harga' => 30000,
                'stok' => 0,
                'unggulan' => false
            ]
        ];

        $unggulan = array_filter($produk, function ($p) {
            return $p['unggulan'] == true;
        });

        return view('beranda', compact('unggulan'));
    }
}
