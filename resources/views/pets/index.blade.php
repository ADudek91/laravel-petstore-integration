<x-layout>
    <x-slot:title>Pets Inventory</x-slot:title>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Pets Inventory</h1>
        <a href="{{ route('pets.create') }}" class="bg-green-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-700 transition shadow-sm">
            + Add New Pet
        </a>
    </div>

    {{-- Filtry statusów --}}
    <div class="mb-8">
        <strong class="block mb-2">Filter by status:</strong>
        <div class="flex space-x-2">
        @foreach(['available', 'pending', 'sold'] as $status)
            <a href="{{ route('pets.index', ['status' => $status]) }}"
                   class="px-5 py-2 rounded-lg text-sm font-bold transition {{ $currentStatus === $status ? 'bg-blue-100 text-blue-600' : 'text-gray-500 hover:text-gray-700 bg-gray-100' }}">
                {{ ucfirst($status) }}
            </a>
        @endforeach
    </div>
            </div>

    @if(count($pets) > 0)
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Photo</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($pets as $pet)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $pet['id'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $pet['name'] ?? 'Unnamed' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @php
                                    $status = $pet['status'] ?? 'unknown';
                                    $colors = ['available' => 'text-green-600', 'pending' => 'text-orange-600', 'sold' => 'text-red-600'];
                                    $colorClass = $colors[$status] ?? 'text-gray-600';
                                @endphp
                                <span class="{{ $colorClass }} font-bold">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if(!empty($pet['photoUrls']) && filter_var($pet['photoUrls'][0] ?? '', FILTER_VALIDATE_URL))
                                    <img src="{{ $pet['photoUrls'][0] }}" alt="Photo" class="max-w-12 max-h-12 rounded">
                                @else
                                    <em class="text-gray-400">No photo</em>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('pets.show', $pet['id']) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                <a href="{{ route('pets.edit', $pet['id']) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                <form action="{{ route('pets.destroy', $pet['id']) }}" method="POST" class="inline" onsubmit="return confirm('Delete this pet?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
    </div>
    @else
        <div class="text-center py-20 bg-white border-2 border-dashed border-gray-200 rounded-2xl">
            <p class="text-gray-400 text-xl font-medium">No pets found with status: <span class="text-gray-600">{{ $currentStatus }}</span> 🐾</p>
        </div>
    @endif
</x-layout>
