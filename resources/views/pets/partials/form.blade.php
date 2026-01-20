<div class="space-y-4">
    <div class="form-group">
        <label for="name" class="block text-sm font-medium text-gray-700 font-bold">Pet Name</label>
        <input type="text" name="name" id="name"
               value="{{ old('name', $pet['name'] ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 border p-2"
               required>
        @error('name')
            <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label for="status" class="block text-sm font-medium text-gray-700 font-bold">Status</label>
        <select name="status" id="status"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 border p-2">
            @foreach(['available', 'pending', 'sold'] as $option)
                <option value="{{ $option }}"
                    {{ old('status', $pet['status'] ?? 'available') === $option ? 'selected' : '' }}>
                    {{ ucfirst($option) }}
                </option>
            @endforeach
        </select>
        @error('status')
            <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group mt-4">
        <label for="photo_url" class="block text-sm font-medium text-gray-700 font-bold">Photo URL</label>
        <input type="text" name="photo_url" id="photo_url"
               value="{{ old('photo_url', $pet['photoUrls'][0] ?? '') }}"
               placeholder="https://example.com/dog.jpg"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 border p-2">
        @error('photo_url')
            <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
        @enderror
</div>
</div>
