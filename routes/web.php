<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Ramdhani Aziz Praptana',
        'kelas' => 'D4SM-48-02',
        'nim'   => '707082400068',
    ]);
});

Route::view('/contact', 'pages.contact');

// satu controller bisa memiliki beberapa method (perintah)
Route::get('/product', [ProductController::class, 'index']);   // menampilkan data
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);