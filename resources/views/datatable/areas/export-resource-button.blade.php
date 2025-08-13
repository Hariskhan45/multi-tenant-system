@if($showExportButton)
    <button wire:click="exportSelected" class="inline-flex items-center rounded-md border border-transparent px-3 py-2 text-sm font-medium leading-4 text-white shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 bg-primary hover:bg-primary-700 disabled:cursor-default disabled:text-gray-300 disabled:bg-primary-700 disabled:hover:bg-primary-700">
        <x-icon.download class="h-4 me-2" />
        {{ __('home.report.export') }}
    </button>
@endif
