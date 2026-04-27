<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    /**
     * Tampilkan daftar produk beserta relasi lokasi.
     * Mendukung parameter ?search= untuk filter berdasarkan nama atau ukuran.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Product::with('location');

        if ($search = $request->query('search')) {
            $keyword = '%' . $search . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', $keyword)
                  ->orWhere('size', 'like', $keyword);
            });
        }

        $products = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk berhasil diambil.',
            'data'    => $products,
        ], 200);
    }

    /**
     * Tampilkan detail satu produk berdasarkan ID.
     */
    public function show(int $id): JsonResponse
    {
        $product = Product::with('location')->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil.',
            'data'    => $product,
        ], 200);
    }

    /**
     * Tambah produk baru ke database.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'barcode'             => 'nullable|string|max:100|unique:products,barcode',
            'size'                => 'nullable|string|max:50',
            'color_code'          => 'nullable|string|max:7',
            'cost_price'          => 'required|numeric|min:0',
            'min_price'           => 'required|numeric|min:0',
            'selling_price'       => 'required|numeric|min:0',
            'stock'               => 'required|integer|min:0',
            'unit'                => 'required|string|max:20',
            'image_path'          => 'nullable|string|max:500',
            'stock_min_threshold' => 'nullable|integer|min:0',
        ]);

        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan.',
            'data'    => $product,
        ], 201);
    }

    /**
     * Update data produk berdasarkan ID.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        $validated = $request->validate([
            'name'                => 'sometimes|required|string|max:255',
            'barcode'             => 'nullable|string|max:100|unique:products,barcode,' . $id,
            'size'                => 'nullable|string|max:50',
            'color_code'          => 'nullable|string|max:7',
            'cost_price'          => 'sometimes|required|numeric|min:0',
            'min_price'           => 'sometimes|required|numeric|min:0',
            'selling_price'       => 'sometimes|required|numeric|min:0',
            'stock'               => 'sometimes|required|integer|min:0',
            'unit'                => 'sometimes|required|string|max:20',
            'image_path'          => 'nullable|string|max:500',
            'stock_min_threshold' => 'nullable|integer|min:0',
        ]);

        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui.',
            'data'    => $product->fresh(),
        ], 200);
    }

    /**
     * Hapus produk berdasarkan ID.
     */
    public function destroy(int $id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus.',
            'data'    => null,
        ], 200);
    }

    /**
     * Update harga modal produk — hanya dapat diakses oleh Owner.
     */
    public function updateCostPrice(Request $request, int $id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        $validated = $request->validate([
            'cost_price' => 'required|numeric|min:0',
        ]);

        $product->update(['cost_price' => $validated['cost_price']]);

        return response()->json([
            'success' => true,
            'message' => 'Harga modal produk berhasil diperbarui.',
            'data'    => $product->fresh(),
        ], 200);
    }

    /**
     * Cari produk berdasarkan kode barcode.
     * Mengembalikan 404 jika barcode tidak ditemukan.
     */
    public function findByBarcode(string $code): JsonResponse
    {
        $product = Product::with('location')
            ->where('barcode', $code)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk dengan barcode tersebut tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditemukan.',
            'data'    => $product,
        ], 200);
    }
}
