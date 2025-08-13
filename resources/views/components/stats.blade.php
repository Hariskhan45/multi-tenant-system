@props(['icon', 'route', 'label', 'stat'])

<div class="relative overflow-hidden rounded-lg bg-white px-4 pt-5 pb-12 shadow sm:px-6 sm:pt-6">
    <dt>
        <div class="absolute rounded-md bg-primary-500 p-3">
            <x-icon.documents class="h-6 w-6 text-white" />
        </div>
        <p class="ms-16 truncate text-sm font-medium text-gray-500">{{ __('entity.document.total') }}</p>
    </dt>
    <dd class="ms-16 flex items-baseline pb-6 sm:pb-7">
        <p class="text-2xl font-semibold text-gray-900">{{ $documentStats->total }}</p>
        <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
            <div class="text-sm">
                <a href="{{ route('documents.index') }}"
                    class="font-medium text-primary-600 hover:text-primary-500">{{ __('global.actions.view_all') }}<span
                        class="sr-only">{{ __('entity.document.total') }}</span></a>
            </div>
        </div>
    </dd>
</div>
