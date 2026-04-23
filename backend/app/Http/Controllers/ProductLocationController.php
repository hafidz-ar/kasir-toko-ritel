<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductLocation;
use App\Services\FileUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductLocationController extends Controller
{
    /**
     * Inject FileUploadService melalui constructor.
     */
    public function __construct(
        private readonly FileUploadService $fileUploadService
    ) {}

    /**
     * Tampilkan data lokasi produk berdasarkan product ID.
     */
    public function show(int $productId): JsonResponse
    {
        $product = Product::find($productId);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        $location = $product->location;

        if (!$location) {
            return response()->json([
                'success' => true,
                'message' => 'Lokasi produk belum tersedia.',
                'data'    => null,
            ], 200);
        }

        // Tambahkan URL publik foto jika ada
        $locationData = $location->toArray();
        if ($location->image_path) {
            $locationData['image_url'] = $this->fileUploadService->getPublicUrl($location->image_path);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lokasi produk berhasil diambil.',
            'data'    => $locationData,
        ], 200);
    }

    /**
     * Simpan atau update lokasi produk beserta foto lokasi.
     * Jika lokasi sudah ada, data akan diperbarui (upsert).
     */
    public function store(Request $request, int $productId): JsonResponse
    {
        $product = Product::find($productId);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        $validated = $request->validate([
            'coordinate_tag' => 'required|string|max:100',
            'photo'          => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $imagePath = null;

        // Proses unggah foto jika ada
        if ($request->hasFile('photo')) {
            try {
                $imagePath = $this->fileUploadService->upload($request->file('photo'));
            } catch (\InvalidArgumentException $e) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'data'    => null,
                ], 422);
            }
        }

        // Buat atau perbarui data lokasi produk
        $locationData = ['coordinate_tag' => $validated['coordinate_tag']];
        if ($imagePath !== null) {
            $locationData['image_path'] = $imagePath;
        }

        $location = ProductLocation::updateOrCreate(
            ['product_id' => $productId],
            $locationData
        );

        // Tambahkan URL publik foto jika ada
        $responseData = $location->toArray();
        if ($location->image_path) {
            $responseData['image_url'] = $this->fileUploadService->getPublicUrl($location->image_path);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lokasi produk berhasil disimpan.',
            'data'    => $responseData,
        ], 201);
    }

    /**
     * Update coordinate_tag dan/atau foto lokasi produk.
     */
    public function update(Request $request, int $productId): JsonResponse
    {
        $product = Product::find($productId);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        $location = $product->location;

        if (!$location) {
            return response()->json([
                'success' => false,
                'message' => 'Lokasi produk belum tersedia. Gunakan POST untuk membuat lokasi baru.',
                'data'    => null,
            ], 404);
        }

        $validated = $request->validate([
            'coordinate_tag' => 'sometimes|required|string|max:100',
            'photo'          => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Update coordinate_tag jika dikirim
        if (isset($validated['coordinate_tag'])) {
            $location->coordinate_tag = $validated['coordinate_tag'];
        }

        // Proses unggah foto baru jika ada
        if ($request->hasFile('photo')) {
            try {
                $imagePath = $this->fileUploadService->upload($request->file('photo'));
                $location->image_path = $imagePath;
            } catch (\InvalidArgumentException $e) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'data'    => null,
                ], 422);
            }
        }

        $location->save();

        // Tambahkan URL publik foto jika ada
        $responseData = $location->toArray();
        if ($location->image_path) {
            $responseData['image_url'] = $this->fileUploadService->getPublicUrl($location->image_path);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lokasi produk berhasil diperbarui.',
            'data'    => $responseData,
        ], 200);
    }
}
