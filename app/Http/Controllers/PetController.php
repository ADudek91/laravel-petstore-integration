<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StorePetRequest;
use App\Services\PetStoreService;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PetController extends Controller
{
    public function __construct(
        protected PetStoreService $petStoreService
    ) {}

    /**
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        try {
            $status = $request->query('status', 'available');

            if (!in_array($status, PetStoreService::STATUSES)) {
                $status = 'available';
            }
            $pets = $this->petStoreService->getPetsByStatus($status);
            $pets = array_slice($pets, 0, 50);

            return view('pets.index', [
                'pets' => $pets,
                'currentStatus' => $status
            ]);

        } catch (Exception $e) {
            return view('pets.index', ['pets' => [], 'currentStatus' => 'available'])
                ->with('error', 'Unable to connect to PetStore API.');
        }
    }

    /**
     * @param int $id
     * @return View
     */
    public function show(int $id): View
    {
        try {
            $pet = $this->petStoreService->findPet($id);
            return view('pets.show', compact('pet'));
        } catch (Exception $e) {
            return view('pets.show', ['error' => $e->getMessage(), 'pet' => null]);
        }
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return view('pets.create');
    }

    /**
     * @param StorePetRequest $request
     * @return RedirectResponse
     * @throws Exception
     */
    public function store(StorePetRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $petData = [
            'id' => random_int(0, 999999999),
            'name' => $validated['name'],
            'status' => $validated['status'],
            'photoUrls' => $request->filled('photo_url') ? [$validated['photo_url']] : [],
            'tags' => []
        ];

        $result = $this->petStoreService->storePet($petData);

        return redirect()->route('pets.index')
            ->with('success', 'Pet added successfully!')
            ->with('petId', $result['id']);
    }

    /**
     * @param int $id
     * @return Factory|RedirectResponse|Illuminate\View\View
     */
    public function edit(int $id)
    {
        try {
            $pet = $this->petStoreService->findPet($id);
            return view('pets.edit', compact('pet'));
        } catch (Exception $e) {
            return redirect()->route('pets.index')->with('error', 'Pet not found for editing.');
        }
    }

    /**
     * @param StorePetRequest $request
     * @param int $id
     * @return RedirectResponse
     * @throws Exception
     */
    public function update(StorePetRequest $request, int $id): RedirectResponse
    {
        $validated = $request->validated();

        $petData = [
            'id' => $id,
            'name' => $validated['name'],
            'status' => $validated['status'],
            'photoUrls' => $request->filled('photo_url') ? [$validated['photo_url']] : [],
            'tags' => []
        ];

        $this->petStoreService->updatePet($petData);

        return redirect()->route('pets.index')
            ->with('success', 'Pet updated successfully!')
            ->with('petId', $id);
    }

    /**
     * @param int $id
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->petStoreService->deletePet($id);
            return redirect()->route('pets.index')->with('success', 'Pet deleted!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Delete error: ' . $e->getMessage());
        }
    }
}

