<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\PetStoreServiceInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class PetStoreService implements PetStoreServiceInterface
{
    public const STATUSES = [
        'available',
        'pending',
        'sold',
    ];

    /**
     * @var string|\Illuminate\Config\Repository|\Illuminate\Foundation\Application|mixed|object|null
     */
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.petstore.base_url', 'https://petstore.swagger.io/v2');
    }

    /**
     * Find a pet by ID
     *
     * @param int $id
     * @return array|null
     * @throws Exception
     */
    public function findPet(int $id): ?array
    {
        try {
            $response = Http::get("{$this->baseUrl}/pet/{$id}");

            if ($response->status() === 404) {
                throw new Exception("Pet with ID {$id} not found");
            }

            if (!$response->successful()) {
                throw new Exception("Failed to fetch pet: HTTP {$response->status()}");
            }

            return $response->json();
        } catch (Exception $e) {
            Log::error('PetStoreService findPet error: ' . $e->getMessage(), [
                'id' => $id,
                'exception' => $e
            ]);
            throw $e;
        }
    }

    /**
     * Store a new pet
     *
     * @param array $data
     * @return array|null
     * @throws Exception
     */
    public function storePet(array $data): ?array
    {
        try {
            $response = Http::post("{$this->baseUrl}/pet", $data);

            if (!$response->successful()) {
                throw new Exception("Failed to store pet: HTTP {$response->status()}");
            }

            return $response->json();
        } catch (Exception $e) {
            Log::error('PetStoreService storePet error: ' . $e->getMessage(), [
                'data' => $data,
                'exception' => $e
            ]);
            throw $e;
        }
    }

    /**
     * Update an existing pet
     *
     * @param array $data
     * @return array|null
     * @throws Exception
     */
    public function updatePet(array $data): ?array
    {
        try {
            $response = Http::put("{$this->baseUrl}/pet", $data);

            if (!$response->successful()) {
                throw new Exception("Failed to update pet: HTTP {$response->status()}");
            }

            return $response->json();
        } catch (Exception $e) {
            Log::error('PetStoreService updatePet error: ' . $e->getMessage(), [
                'data' => $data,
                'exception' => $e
            ]);
            throw $e;
        }
    }

    /**
     * Delete a pet by ID
     *
     * @param int $id
     * @return bool
     * @throws Exception
     */
    public function deletePet(int $id): bool
    {
        try {
            $response = Http::delete("{$this->baseUrl}/pet/{$id}");

            if ($response->status() === 404) {
                throw new Exception("Pet with ID {$id} not found");
            }

            if (!$response->successful()) {
                throw new Exception("Failed to delete pet: HTTP {$response->status()}");
            }

            return true;
        } catch (Exception $e) {
            Log::error('PetStoreService deletePet error: ' . $e->getMessage(), [
                'id' => $id,
                'exception' => $e
            ]);
            throw $e;
        }
    }

    /**
     * Get pets by status
     *
     * @param string $status
     * @return array
     */
    public function getPetsByStatus(string $status = 'available'): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/pet/findByStatus", [
                'status' => $status
            ]);

            return $response->json() ?? [];
        } catch (Exception $e) {
            Log::error('PetStoreService getPetsByStatus error: ' . $e->getMessage());
            return [];
        }
    }
}
