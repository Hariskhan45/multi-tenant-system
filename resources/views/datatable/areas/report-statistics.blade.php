@if(isset($statistics) && $statistics)
<div class="w-full mt-4">
    <ul class="flex flex-col gap-4 items-center justify-center sm:flex-row">
        <li class="flex flex-1 w-full text-center bg-gray-200 px-12 py-10 rounded-lg">
            <x-icon.submission class="flex-1 h-20 text-primary" />
            <div class="flex-1">
                <h4 class="text-4xl text-primary font-semibold">{{ $statistics['total'] }}</h4>
                <p class="mt-3 text-gray-600 font-medium">{{ __('home.total') }}</p>
            </div>
        </li>
        <li class="flex flex-1 w-full text-center bg-gray-200 px-12 py-10 rounded-lg">
            <x-icon.pending class="flex-1 h-20 text-primary" />
            <div class="flex-1">
                <h4 class="text-4xl text-primary font-semibold">{{ $statistics['pending'] }}</h4>
                <p class="mt-3 text-gray-600 font-medium">{{ __('home.pending') }}</p>
            </div>
        </li>
    </ul>
</div>

<div class="w-full mt-4 mb-4">
    <ul class="flex flex-col gap-4 items-center justify-center sm:flex-row">
        <li class="flex flex-1 w-full text-center bg-gray-200 px-12 py-10 rounded-lg">
            <x-icon.change-request class="flex-1 h-20 text-primary" />
            <div class="flex-1">
                <h4 class="text-4xl text-primary font-semibold">{{ $statistics['change_request'] }}</h4>
                <p class="mt-3 text-gray-600 font-medium">{{ __('home.change_request') }}</p>
            </div>
        </li>
        <li class="flex flex-1 w-full text-center bg-gray-200 px-12 py-10 rounded-lg">
            <x-icon.approved class="flex-1 h-20 text-primary" />
            <div class="flex-1">
                <h4 class="text-4xl text-primary font-semibold">{{ $statistics['approved'] }}</h4>
                <p class="mt-3 text-gray-600 font-medium">{{ __('home.approved') }}</p>
            </div>
        </li>
        <li class="flex flex-1 w-full text-center bg-gray-200 px-12 py-10 rounded-lg">
            <x-icon.rejected class="flex-1 h-20 text-primary" />
            <div class="flex-1">
                <h4 class="text-4xl text-primary font-semibold">{{ $statistics['rejected'] }}</h4>
                <p class="mt-3 text-gray-600 font-medium">{{ __('home.rejected') }}</p>
            </div>
        </li>
    </ul>
</div>
@endif

