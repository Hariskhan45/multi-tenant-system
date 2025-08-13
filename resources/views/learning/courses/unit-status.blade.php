<div class="filament-forms-field-wrapper">
    <div class="space-y-2">
        <div class="flex items-center justify-between space-x-2 rtl:space-x-reverse">
            <label class="filament-forms-field-wrapper-label inline-flex items-center space-x-3 rtl:space-x-reverse" for="attachments.record-1.title">
                <span class="text-sm font-medium leading-4 text-gray-700">
                    {{ $getLabel() }}
                </span>
            </label>
            <x-badge color="{{ $getStatus()->getColor() }}" class="text-sm ms-4" id="status-badge">
                {{ $getStatus()->getLabel() }}
            </x-badge>
        </div>
    </div>
</div>
