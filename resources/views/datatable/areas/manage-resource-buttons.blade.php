@if(isset($createBtn) && $createBtn)
<x-button route="{{ $createRoute ?? '' }}">
    <x-icon.plus class="h-4 me-2" />
    {{ __('global.actions.create') }}
</x-button>
@endif
@if(isset($listBtn) && $listBtn)
<x-button route="{{ $listRoute ?? '' }}">
    <x-icon.details class="h-4 me-2" />
    {{ __('global.actions.list') }}
</x-button>
@endif
@if(isset($trashBtn) && $trashBtn)
<x-button route="{{ $trashRoute ?? '' }}">
    <x-icon.trash class="h-4 me-2" />
    {{ __('global.actions.trash') }}
</x-button>
@endif
@if(isset($exportBtn) && $exportBtn)
<x-button onclick="Livewire.emit('open:ExportSchoolModal')">
    <x-icon.download class="h-4 me-2" />
    {{ __('global.actions.export') }}
</x-button>
@endif
@if(isset($importBtn) && $importBtn)
<x-button route="{{ $importRoute ?? '' }}">
    <x-icon.upload class="h-4 me-2" />
    {{ __('global.actions.import') }}
</x-button>
@endif
