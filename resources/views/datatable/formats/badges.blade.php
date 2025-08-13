
@foreach ($items as $item)
    <x-badge color="{{ $item['color'] }}" class="mb-1">
        {{ $item['text'] }}
    </x-badge>
    <br>
@endforeach
