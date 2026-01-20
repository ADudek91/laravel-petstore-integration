<?php

declare(strict_types=1);

namespace App\Contracts;

interface PetStoreServiceInterface
{
    /**
     * @param int $id
     * @return ?array
     */
    public function findPet(int $id): ?array;

    /**
     * @param array $data
     * @return ?array
     */
    public function storePet(array $data): ?array;


    /**
     * @param array $data
     * @return array|null
     */
    public function updatePet(array $data): ?array;

    /**
     * @param int $id
     * @return void
     */
    public function deletePet(int $id): bool;

    /**
     * @param string $status
     * @return array
     */
    public function getPetsByStatus(string $status): array;
}
