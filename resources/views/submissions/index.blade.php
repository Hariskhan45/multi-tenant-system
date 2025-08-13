@extends('layouts.app')

@section('title', __('entity.submission.submissions'))

@section('content')
    <div>
        <div class="bg-white border border-gray-200 rounded-md p-5 shadow-sm mb-10"
        x-data="{
            redirect: function () {
                var qrInput = document.getElementById('qr');
                var uuidPattern = /^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$/;

                if(uuidPattern.test(qrInput.value)) {
                    window.open('/submissions/version/' + qrInput.value, '_blank');
                }

                qrInput.value = '';
                qrInput.focus();
            }
        }">
            <div class="flex items-center gap-5">
                <x-icon.qr class="h-9 hidden md:block" />
                <label class="text-sm font-medium text-gray-700 hidden md:block" for="qr">
                    {{ __('entity.submission.qr') }}
                </label>
                <div class="mt-1 flex-1">
                    <input name="qr" id="qr" autofocus="autofocus" autocomplete="off" type="text" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                </div>
                <x-button x-on:click="redirect">
                    <x-icon.view class="h-4"/>
                    <span class="hidden md:block ms-2">{{ __('entity.submission.open_version') }}</span>
                </x-button>
            </div>
        </div>
        @livewire('data-tables.submissions-data-table')
    </div>
@endsection
