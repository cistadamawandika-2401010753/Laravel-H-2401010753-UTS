<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use Illuminate\View\View; // Jika menggunakan type hinting

class ProductController extends Controller
{
    // Ubah data produk menjadi data layanan konveksi
    public function index()
    {
        $produk = [
            [
                'nama' => 'Kaos & Polo Custom',
                'harga' => 'Rp 45.000',
                'deskripsi' => 'Cotton Combed 24s/30s, Sablon & Bordir, Min 24 pcs',
                'min_order' => 24
            ],
            [
                'nama' => 'Jaket & Hoodie',
                'harga' => 'Rp 120.000',
                'deskripsi' => 'Bahan Fleece/Baby Terry, Zipper/Pullover, Semua ukuran',
                'min_order' => 12
            ],
            [
                'nama' => 'Totebag',
                'harga' => 'Rp50.000',
                'deskripsi' => 'Bahan Drill premium, Desain kantor/pabrik, Bordir logo',
                'min_order' => 12
            ],
            [
                'nama' => 'Slayer',
                'harga' => 'Rp 10.000',
                'deskripsi' => 'Slayer satuan,Hasil rapi dan kuat',
                'min_order' => 1
            ],
            [
                'nama' => 'Diskon Komunitas',
                'harga' => 'Potongan 10%',
                'deskripsi' => 'Diskon khusus untuk pesanan di atas 100 pcs (Kaos/Jaket)',
                'min_order' => 100
            ],
        ];

        // Memuat view dengan data produk konveksi
        return view('produk.index', data: compact('produk'));
    }
}