<?php
// product-service/app/Services/UserServiceClient.php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

/**
 * UserServiceClient — bertanggung jawab untuk komunikasi HTTP
 * ke User Service. Menggunakan Laravel Http Facade.
 */
class UserServiceClient
{
    /**
     * Base URL diambil dari env USER_SERVICE_URL.
     */
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.user_service.url'), '/');
    }

    /**
     * Mengambil data user berdasarkan ID dari User Service.
     *
     * @param  int  $userId
     * @return array|null   Mengembalikan array data user, atau null jika tidak ditemukan / error.
     */
    public function findUser(int $userId): ?array
    {
        try {
            $response = Http::timeout(5)       // timeout 5 detik
                ->acceptJson()
                ->get("{$this->baseUrl}/api/users/{$userId}");

            // Jika response 200 dan success = true, kembalikan data user
            if ($response->successful() && $response->json('success')) {
                return $response->json('data');
            }

            return null;

        } catch (RequestException $e) {
            // Jika User Service tidak bisa dihubungi (down/timeout)
            return null;
        }
    }
}