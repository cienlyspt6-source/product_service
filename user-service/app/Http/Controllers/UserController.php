<?php
// user-service/app/Http/Controllers/UserController.php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * GET /api/users
     * Mengambil semua data user dari database.
     */
    public function index(): JsonResponse
    {
        $users = User::all();

        return response()->json([
            'success' => true,
            'data'    => $users,
        ], 200);
    }

    /**
     * POST /api/users
     * Membuat user baru dengan validasi input.
     */
    public function store(Request $request): JsonResponse
    {
        // Validasi request — name & email wajib, email harus unik
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
        ]);

        $user = User::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dibuat.',
            'data'    => $user,
        ], 201);
    }

    /**
     * GET /api/users/{id}
     * Mengambil data satu user berdasarkan ID.
     * Mengembalikan 404 JSON jika user tidak ditemukan.
     */
    public function show(int $id): JsonResponse
    {
        $user = User::find($id);

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => "User dengan ID {$id} tidak ditemukan.",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $user,
        ], 200);
    }
}