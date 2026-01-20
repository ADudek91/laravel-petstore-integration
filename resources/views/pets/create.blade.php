<x-layout>
    <x-slot:title>Add New Pet</x-slot:title>

    <h1>Add New Pet to Store</h1>
    <p><a href="{{ route('pets.index') }}">← Back to list</a></p>
        <form method="POST" action="{{ route('pets.store') }}">
            @csrf
                @include('pets.partials.form')
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-success">Create Pet</button>
            <a href="{{ route('pets.index') }}" class="btn">Cancel</a>
            </div>
        </form>
</x-layout>
