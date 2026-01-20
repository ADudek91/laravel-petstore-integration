<x-layout>
    <x-slot:title>
        Pet Details: {{ $pet['name'] ?? 'Unknown' }}
    </x-slot:title>

    <p><a href="{{ route('pets.index') }}">← Back to pets</a></p>
    @if(isset($error))
        <div class="alert alert-error">
            <strong>Error!</strong> {{ $error }}
        </div>
    @elseif($pet)
        <h2>Pet Details</h2>
        <table>
            <tr>
                <th>Field</th>
                <th>Value</th>
            </tr>
            <tr>
                <td>ID</td>
                <td>{{ $pet['id'] }}</td>
            </tr>
            <tr>
                <td>Name</td>
                <td><strong>{{ $pet['name'] ?? 'N/A' }}</strong></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>
                    @php
                        $status = $pet['status'] ?? 'unknown';
                        $colors = ['available' => 'green', 'pending' => 'orange', 'sold' => 'red'];
                        $color = $colors[$status] ?? 'gray';
                    @endphp
                    <span style="color: {{ $color }}; font-weight: bold;">
                        {{ ucfirst($status) }}
                    </span>
                </td>
            </tr>
            <tr>
                <td>Category</td>
                <td>{{ $pet['category']['name'] ?? 'Uncategorized' }}</td>
            </tr>
            <tr>
                <td>Tags</td>
                <td>
                                @forelse($pet['tags'] ?? [] as $tag)
                        <span style="background: #e0e0e0; padding: 2px 6px; border-radius: 3px; margin-right: 5px;">
                                        {{ $tag['name'] ?? '' }}
                                    </span>
                                @empty
                        <em>No tags</em>
                    @endforelse
                </td>
            </tr>
            <tr>
                <td>Photos</td>
                <td>
                    @forelse($pet['photoUrls'] ?? [] as $url)
                        <div>
                            <img src="{{ $url }}" alt="Pet Photo" style="max-width: 200px; max-height: 200px; margin: 5px 0;" onerror="this.style.display='none'">
                            <br>
                            <small>{{ $url }}</small>
        </div>
                    @empty
                        <em>No photos</em>
                    @endforelse
                </td>
            </tr>
        </table>
        <p>
            <a href="{{ route('pets.edit', $pet['id']) }}" class="btn">Edit Pet</a>
            <a href="{{ route('pets.index') }}" class="btn">Back to list</a>
        </p>
    @else
        <div class="alert alert-error">Pet data could not be retrieved.</div>
    @endif
</x-layout>
