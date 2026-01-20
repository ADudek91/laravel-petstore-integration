@props(['pet'])

@php
    $statusColors = [
        'available' => 'bg-green-100 text-green-800',
        'pending'   => 'bg-yellow-100 text-yellow-800',
        'sold'      => 'bg-red-100 text-red-800',
        'default'   => 'bg-gray-100 text-gray-800'
    ];
    $status = $pet['status'] ?? 'unknown';
    $colorClass = $statusColors[$status] ?? $statusColors['default'];
@endphp

<div class="border rounded-lg p-5 bg-white shadow-sm flex flex-col justify-between">
    <div>
        {{-- Photo Logic --}}
        @if(!empty($pet['photoUrls']) && filter_var($pet['photoUrls'][0] ?? '', FILTER_VALIDATE_URL))
            <img src="{{ $pet['photoUrls'][0] }}" alt="Photo" class="w-full h-40 object-cover rounded-md mb-4">
        @else
            <div class="w-full h-40 bg-gray-100 flex items-center justify-center rounded-md mb-4 text-gray-400">
                No photo
            </div>
        @endif

        <div class="flex justify-between items-start">
            <h3 class="font-bold text-lg">{{ $pet['name'] ?? 'Unnamed' }}</h3>
            <span class="{{ $colorClass }} px-3 py-1 rounded-full text-xs font-bold uppercase">
                {{ $status }}
            </span>
        </div>
        <p class="text-sm text-gray-500">ID: {{ $pet['id'] }}</p>
    </div>

    <div class="mt-4 pt-4 border-t flex justify-between items-center">
        <a href="{{ route('pets.show', $pet['id']) }}" class="text-blue-600 hover:underline">View</a>
        <a href="{{ route('pets.edit', $pet['id']) }}" class="text-blue-600 hover:underline">Edit</a>

        <form action="{{ route('pets.destroy', $pet['id']) }}" method="POST" onsubmit="return confirm('Delete?')">
            @csrf @method('DELETE')
            <button class="text-red-500">Delete</button>
        </form>
    </div>
</div>
