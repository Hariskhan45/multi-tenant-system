@props(['cancelRoute' => '', 'onCancelClick' => ''])

<div>
    <x-button wire:click="submit()" wire:loading.attr="disabled">
        @if ($this->isUpdateMode())
            {{ __('global.actions.update') }}
        @else
            {{ __('global.actions.create') }}
        @endif
        <div wire:loading wire:target="submit">
            <x-animation.loader />
        </div>
    </x-button>

    <x-button.white route="{{ $cancelRoute }}" onclick="{{ $onCancelClick }}" class="mx-2">
        {{ __('global.actions.cancel') }}
    </x-button.white>
</div>
