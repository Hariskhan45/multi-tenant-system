<form action="{{ $route }}" method="POST"
    onsubmit="return confirm('{{ __('global.confirms.restore') }}');">
    @csrf

    <button type="submit" class="text-primary">
        <x-icon.untrash class="h-6 me-2" />
    </button>
</form>
