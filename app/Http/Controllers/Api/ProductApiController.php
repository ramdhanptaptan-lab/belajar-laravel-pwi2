<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductApiController extends Controller
{
    /**
     * GET /api/products
     * Mengambil seluruh data produk dari database dalam format JSON.
     */
    public function index(): JsonResponse
    {
        $products = Product::orderBy('id_product', 'desc')->get();

        return response()->json([
            'success'    => true,
            'message'    => 'Daftar data produk berhasil diambil',
            'total_data' => $products->count(),
            'data'       => $products,
        ], 200);
    }

    /**
     * GET /api/products/{id}
     * Mengambil detail 1 produk berdasarkan primary key (id_product).
     */
    public function show($id): JsonResponse
    {
        $product = Product::find($id);

        // Jika ID tidak ditemukan, kembalikan status 404 Not Found
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Data produk dengan ID ' . $id . ' tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        // Jika ditemukan, kembalikan data dengan status 200 OK
        return response()->json([
            'success' => true,
            'message' => 'Detail data produk berhasil diambil',
            'data'    => $product,
        ], 200);
    }
}