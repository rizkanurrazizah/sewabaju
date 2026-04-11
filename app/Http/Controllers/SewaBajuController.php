<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SewaBajuController extends Controller
{
    // fungsi ambil data
    public function getData()
    {
        return [
            [
                'nama' => 'Dress Pesta',
                'ukuran' => 'M',
                'harga' => 150000,
                'gambar' => 'dress.jpg'
            ],
            [
                'nama' => 'Kebaya Modern',
                'ukuran' => 'S',
                'harga' => 200000,
                'gambar' => 'kebaya.jpg'
            ],
            [
                'nama' => 'Jas Pria',
                'ukuran' => 'L',
                'harga' => 180000,
                'gambar' => 'jas.jpg'
            ]
        ];
    }

    // fungsi tampilkan ke view
    public function tampilkan()
    {
        $data = $this->getData();
        return view('sewabaju', compact('data'));
    }
}
