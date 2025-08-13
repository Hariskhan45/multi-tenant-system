<form wire:submit.prevent="submit">
    {{ $this->form }}

    <hr class="mb-5 mt-8">

    <x-button type="submit">
        {{ ($this->announcementLabel->id) ? __('global.actions.update') : __('global.actions.create') }}
    </x-button>

    <x-button.white route="{{ route('announcement-labels.index') }}">
        {{ __('global.actions.cancel') }}
    </x-button.white>
</form>
