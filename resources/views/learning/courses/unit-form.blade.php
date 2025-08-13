<form wire:submit.prevent="submit">
    {{ $this->form }}

    <hr class="mb-5 mt-8">

    <x-button type="submit">
        {{ __('global.actions.update') }}
    </x-button>

    <x-button.white route="{{ route('courses.edit', ['course' => $course]) }}">
        {{ __('global.actions.cancel') }}
    </x-button.white>
</form>


