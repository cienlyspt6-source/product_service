<?php
// product-service/app/Http/Controllers/ProductController.php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\UserServiceClient;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    private UserServiceClient $userService;

    /**
     * Constructor — inisialisasi UserServiceClient.
     */
    public function __construct(UserServiceClient $userService)
    {
        $this->userService = $userService;
    }

    /**
     * GET /api/products
     * Mengambil semua produk dari database.
     */
    public function index(): JsonResponse
    {
        $products = Product::all();

        // Untuk setiap product, ambil data user dari User Service
        $productsWithUser = $products->map(function ($product) {
            $user = $this->userService->findUser($product->user_id);

            return [
                'id' => $product->id,
                'user_id' => $product->user_id,
                'name' => $product->name,
                'description' => $product->description,
                'price' => $product->price,
                'stock' => $product->stock,
                'user' => $user,  // data user dari service
            ];
        });

        return response()->json([
            'success' => true,
            'data'    => $productsWithUser,
        ], 200);
    }

    /**
     * POST /api/products
     * Membuat produk baru.
     *
     * Alur:
     * 1. Validasi input request
     * 2. Panggil User Service untuk verifikasi user_id
     * 3. Jika user tidak ditemukan → return error 404
     * 4. Jika user ditemukan → simpan produk & return 201
     */
    public function store(Request $request): JsonResponse
    {
        // Validasi input
        $validated = $request->validate([
            'user_id'     => 'required|integer|min:1',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        // Panggil User Service untuk verifikasi user
        $user = $this->userService->findUser($validated['user_id']);

        // Jika user tidak ditemukan, tolak pembuatan produk
        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => "User dengan ID {$validated['user_id']} tidak ditemukan di User Service.",
                'error'   => 'USER_NOT_FOUND',
            ], 404);
        }

        // User valid — simpan produk
        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dibuat.',
            'data'    => [
                'product' => $product,
                'user'    => $user,   // sertakan data user untuk konfirmasi
            ],
        ], 201);
    }

    /**
     * GET /api/products/{id}
     * Mengambil satu produk beserta data user-nya dari User Service.
     */
    public function show(int $id): JsonResponse
    {
        $product = Product::find($id);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => "Produk dengan ID {$id} tidak ditemukan.",
            ], 404);
        }

        // Ambil data user dari User Service (opsional — jika gagal tetap return produk)
        $user = $this->userService->findUser($product->user_id);

        return response()->json([
            'success' => true,
            'data'    => [
                'product' => $product,
                'user'    => $user ?? ['id' => $product->user_id, 'note' => 'User Service unavailable'],
            ],
        ], 200);
    }
}