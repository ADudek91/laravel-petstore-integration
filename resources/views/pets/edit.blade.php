<x-layout>
    <x-slot:title>Edit Pet: {{ $pet['name'] ?? '' }}</x-slot:title>

    <div class="max-w-2xl mx-auto p-6 bg-white shadow rounded-lg border">
        <h1 class="text-2xl font-bold mb-2">Edit Pet: {{ $pet['name'] ?? '' }}</h1>
        <p class="mb-6"><a href="{{ route('pets.index') }}" class="text-gray-600 hover:underline">← Back to list</a></p>

        <form method="POST" action="{{ route('pets.update', $pet['id']) }}">
            @csrf
            @method('PUT')
            @include('pets.partials.form')

            <div class="mt-6 flex gap-2">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded font-bold hover:bg-green-700">
                    Update Changes
                </button>
                <a href="{{ route('pets.index') }}" class="px-6 py-2 text-gray-600 hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-layout>
