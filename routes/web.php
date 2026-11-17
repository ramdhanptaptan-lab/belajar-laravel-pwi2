<?php

use App\Http\Controllers\CategoryController;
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

// menampilkan data dari database
Route::get('/product', [ProductController::class, 'index']);
// form insert data (WAJIB di atas /product/{id})
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);
// memasukkan data dari form ke database
Route::post('/product', [ProductController::class, 'store']);
// detail produk berdasarkan id
Route::get('/product/{id}', [ProductController::class, 'show']);
// form edit
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);
// menyimpan perubahan
Route::put('/product/{id}', [ProductController::class, 'update']);
// menghapus data
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

// resource controller untuk kategori produk (dibuat di B.3)
Route::resource('/category', CategoryController::class);