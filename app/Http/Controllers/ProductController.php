<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $data_toko = [
            'nama_toko'   => 'Ramdhani Aziz Praptana',
            'alamat_toko' => 'Jl. Terus Jadian Kagak',
            'status_toko' => 'Belum Pasti',
        ];

        // kita gunakan Eloquent ORM
        $data_product = Product::get(); // mengambil semua data pada tabel products

        return view('pages.product.show', [
            'data_toko'   => $data_toko,
            'data_produk' => $data_product,
        ]);
    }

   public function addProduct()
{
    return view('pages.product.addProduct');
}

}