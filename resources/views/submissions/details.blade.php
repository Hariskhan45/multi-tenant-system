@extends('layouts.app')

@section('title')
<div class="flex items-center text-sm">
    {{ __('entity.submission.reg_no') }}
    <x-badge color="green" class="text-sm ms-4">
        {{ $submission->code }}
    </x-badge>
</div>
@endsection

@section('actions')
@if(count($submission->versions) > 0)
<div class="flex items-center text-sm">
    <select
        class="print:hidden mt-1 block rounded-md border-gray-300 py-2 ps-3 pe-10 text-base focus:ring-1 focus:ring-primary-500 focus:border-primary-500 focus:outline-none sm:text-sm"
        name="version"
        id="version"
        x-data
        x-on:change="window.location.href = $event.target.options[$event.target.selectedIndex].dataset.url"
    >
        <option value="" data-url="{{ route('submissions.show', ['submission' => $submission->id]) }}">{{ __('entity.submission.latest') }}</option>
        @foreach($submission->versions as $v)
            <option
                value="{{ $v->id }}"
                @if(isset($version) && $v->id == $version->id) selected="selected" @endif
                @if($v->id == $submission->approved_version_id) class="badge-green" @endif
                data-url="{{ route('submissions.version', ['version' => $v->id]) }}">
                {{ $v->date_created->format('Y-m-d H:i') }}
            </option>
        @endforeach
    </select>
    @if(isset($version))
    <div class="flex flex-center-none h-12 ms-4 gap-2">
        @if(!empty($version->pdf))
        <x-button route="{!! $version->pdf !!}" target="_blank">
            <x-icon.pdf class="h-6"/>
        </x-button>
        @endif
        @if(isset($qr))
        <img class="w-full h-full"
            src="data:image/png;base64, {!! $qr !!}"
            alt="">

        @endif
    </div>
    @endif
</div>
@endif
@endsection

@section('content')
<div class="p-3 md:p-0 space-y-5">
    <div class="grid grid-cols-2 lg:grid-cols-5 md:grid-cols-2 gap-5 p-3">
        <!-- Full Name -->
        <div class="col-span-2 flex items-start space-x-2 rtl:space-x-reverse">
            @if ($submission->photo)
            <img src="{{ $submission->photo }}" class="w-12 h-12 rounded-full object-cover">
            @else
            <x-icon.avatar class="w-12" />
            @endif
            <div>
                @if(isset($version) && $version->data->getFullName() != $submission->getFullName())
                <x-badge color="orange" class="text-sm">
                    {{ $version->data->getFullName() }}
                </x-badge>
                @endif
                <dd class="font-medium">
                    {{ $submission->getFullName() }}
                </dd>
                <dt class="text-gray-500 text-sm font-medium">
                    {{ __('entity.submission.name') }}
                </dt>
            </div>
        </div>

        <!-- Mother Name -->
        <div>
            @if(isset($version) && $version->data->getMotherFullName() != $submission->getMotherFullName())
            <x-badge color="orange" class="text-sm">
                {{ $version->data->getMotherFullName() }}
            </x-badge>
            @endif
            <dd class="font-medium">
                {{ $submission->getMotherFullName() }}
            </dd>
            <dt class="text-gray-500 text-sm font-medium">
                {{ __('entity.submission.mother_name') }}
            </dt>
        </div>

         <!-- Gender -->
         <div>
            @if(isset($version) && $version->data->gender->getLabel() != $submission->gender->getLabel())
            <x-badge color="orange" class="text-sm">
                {{ $version->data->gender->getLabel() }}
            </x-badge>
            @endif
            <dd class="font-medium">
                {{ $submission->gender->getLabel() }}
            </dd>
            <dt class="text-gray-500 text-sm font-medium">
                {{ __('entity.submission.gender') }}
            </dt>
        </div>

        <!-- Buttons -->
        <div class="print:hidden">
            <div class="grid grid-cols-5 gap-2">
                <!-- Back Button -->
                <x-button.action class="justify-center rtl:rotate-180" route="{{ url()->previous() }}">
                    <x-icon.back class="h-5" />
                </x-button.action>

                <!-- Print Button -->
                <x-button.action onclick="window.print()" class="justify-center">
                    <x-icon.print class="h-5" />
                </x-button.action>

                <!-- View History Button -->
                <x-button.action class="col-span-3 justify-center py-1.5 md:py-1" onclick="Livewire.emit('open:SubmissionHistoryModal')">
                    <x-icon.history class="h-5 me-2" />
                    {{ __('entity.submission.actions.view_history') }}
                </x-button.action>
            </div>
            @can('submission.update')
            <div class="mt-2">
                @if ($submission->status->canChange())
                <x-button class="w-full justify-center" onclick="Livewire.emit('open:ChangeSubmissionStatusModal')" id="change-status-btn">
                    {{ __('entity.submission.actions.change_status') }}
                </x-button>
                @endif
            </div>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-5 border-2 bg-gray-100 border-gray-200 p-3 rounded-md">
        <!-- Type -->
        <div>
            @if(isset($version) && $version->data->type?->getLabel() != $submission->type?->getLabel())
            <x-badge color="orange" class="text-sm">
                {{ $version->data->type?->getLabel() }}
            </x-badge>
            @endif
            <dd class="font-medium">
                <x-badge color="{{ $submission->type?->getColor() }}" class="text-sm">
                    {{ $submission->type?->getLabel() }}
                </x-badge>
            </dd>
            <dt class="text-gray-500 text-sm font-medium ms-1.5">
                {{ __('entity.submission.student_type') }}
            </dt>
        </div>

        <!-- Directorate -->
        <div>
            @if(isset($version) && $version->data->directorate != $submission->directorate)
            <x-badge color="orange" class="text-sm">
                {{ $version->data->directorate?->name ?? '-' }}
            </x-badge>
            @endif
            <dd class="font-medium flex">
                @if($submission->directorate?->trashed())
                    <x-icon.circle-x stroke="red" class="h-5 me-1" />
                @endif
                {{ $submission->directorate?->name ?? '-' }}
            </dd>
            <dt class="text-gray-500 text-sm font-medium">
                {{ __('entity.directorate.directorate') }}
            </dt>
        </div>

        <!-- Stage -->
        <div>
            @if(isset($version) && $version->data->stage != $submission->stage)
            <x-badge color="orange" class="text-sm">
                {{ $version->data->stage?->name ?? '-' }}
            </x-badge>
            @endif
            <dd class="font-medium flex">
                @if($submission->stage?->trashed())
                    <x-icon.circle-x stroke="red" class="h-5 me-1" />
                @endif
                {{ $submission->stage?->name ?? '-' }}
            </dd>
            <dt class="text-gray-500 text-sm font-medium">
                {{ __('entity.stage.stage') }}
            </dt>
        </div>

        <!-- Phone -->
        <div>
            @if(isset($version) && $version->data->user?->phone != $submission->user?->phone)
            <x-badge color="orange" class="text-sm">
                {{ $version->data->user?->phone ?? '-' }}
            </x-badge>
            @endif
            <dd class="font-medium ltr rtl:text-right">
                {{ $submission->user?->phone ?? '-' }}
            </dd>
            <dt class="text-gray-500 text-sm font-medium">
                {{ __('entity.submission.phone') }}
            </dt>
        </div>

        <!-- Status -->
        <div>
            <dd class="font-medium">
                <x-badge color="{{ $submission->status->getColor() }}" class="text-sm" id="status-badge">
                    {{ $submission->status?->getLabel() }}
                </x-badge>
            </dd>
            <dt class="text-gray-500 text-sm font-medium ms-1.5">
                {{ __('entity.submission.sub_status') }}
            </dt>
        </div>

        <!-- Date -->
        <div>
            <dd class="font-medium">
                {{ $submission->date_created->format('Y-m-d H:i') }}
            </dd>
            <dt class="text-gray-500 text-sm font-medium">
                {{ __('entity.submission.sub_date') }}
            </dt>
        </div>
    </div>

    <hr>

    <!-- Personal Information -->
    <div>
        <h2 class="text-lg font-semibold text-primary mb-5">
            {{ __('entity.submission.personal_info') }}
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
            <!-- Identity -->
            <div class="col-span-2">
                <div class="space-y-2">
                    <dt class="text-sm font-medium flex items-center">
                        <x-icon.id class="h-4 me-1" />
                        {{ __('entity.submission.identity') }}
                    </dt>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 border-2 bg-gray-100 border-gray-200 p-3 rounded-md">
                        <!-- Identity No -->
                        <div class="col-span-2">
                            @if(isset($version) && $version->data->unified_id != $submission->unified_id)
                            <x-badge color="orange" class="text-sm">
                                {{ $version->data->unified_id ?? '-' }}
                            </x-badge>
                            @endif
                            <dd class="font-medium ltr rtl:text-right">
                                {{ $submission->unified_id ?? '-' }}
                            </dd>
                            <dt class="text-gray-500 text-sm font-medium">
                                {{ __('entity.submission.identity_no') }}
                            </dt>
                        </div>

                        <!-- Identity Date -->
                        <div>
                            @if(isset($version) && $version->data->unified_id_date?->format('Y-m-d') != $submission->unified_id_date?->format('Y-m-d'))
                            <x-badge color="orange" class="text-sm">
                                {{ $version->data->unified_id_date?->format('Y-m-d') ?? '-' }}
                            </x-badge>
                            @endif
                            <dd class="font-medium">
                                {{ $submission->unified_id_date?->format('Y-m-d') ?? '-' }}
                            </dd>
                            <dt class="text-gray-500 text-sm font-medium">
                                {{ __('entity.submission.identity_date') }}
                            </dt>
                        </div>

                        <!-- Birth Date -->
                        <div>
                            @if(isset($version) && $version->data->birth_date->format('Y-m-d') != $submission->birth_date->format('Y-m-d'))
                            <x-badge color="orange" class="text-sm">
                                {{ $version->data->birth_date->format('Y-m-d') }}
                            </x-badge>
                            @endif
                            <dd class="font-medium">
                                {{ $submission->birth_date->format('Y-m-d') }}
                            </dd>
                            <dt class="text-gray-500 text-sm font-medium">
                                {{ __('entity.submission.birth_date') }}
                            </dt>
                        </div>
                    </div>
                </div>
            </div>

            <!-- School -->
            <div class="col-span-2 md:col-span-1">
                <div class="space-y-2">
                    <dt class="text-sm font-medium flex items-center">
                        <x-icon.school class="h-4 me-1" />
                        {{ __('entity.submission.school') }}
                    </dt>
                    <div class="grid grid-cols-1 lg:grid-cols-2 md:grid-cols-2 gap-5 border-2 bg-gray-100 border-gray-200 p-3 rounded-md">
                        <!-- Previous School -->
                        <div class="col-span-2">
                            @if(isset($version) && $version->data->school != $submission->school)
                            <x-badge color="orange" class="text-sm">
                                {{ $version->data->school?->name ?? $version->data->school_name ?? '-' }}
                            </x-badge>
                            @endif
                            <dd class="font-medium flex">
                                @if($submission->school?->trashed())
                                    <x-icon.circle-x stroke="red" class="h-5 me-1" />
                                @endif
                                @if(!$submission->school)
                                    <x-icon.pen stroke="orange" class="h-5 me-1" />
                                @endif
                                {{ $submission->school?->name ?? $submission->school_name ?? '-' }}
                            </dd>
                            <dt class="text-gray-500 text-sm font-medium">
                                {{ __('entity.submission.prev_school') }}
                            </dt>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 @if($submission->type === \App\Enums\SubmissionType::Retrograduate) md:grid-cols-3 @else md:grid-cols-2 @endif gap-5">
            <!-- Address -->
            <div class="col-span-2">
                <div class="space-y-2">
                    <dt class="text-sm font-medium flex items-center">
                        <x-icon.pin class="h-4 me-1" />
                        {{ __('entity.submission.address') }}
                    </dt>
                    <div class="grid grid-cols-1 lg:grid-cols-6 md:grid-cols-2 gap-5 border-2 bg-gray-100 border-gray-200 p-3 rounded-md">
                        <!-- District -->
                        <div>
                            @if(isset($version) && $version->data->district != $submission->district)
                            <x-badge color="orange" class="text-sm">
                                {{ $version->data->district ?? '-' }}
                            </x-badge>
                            @endif
                            <dd class="font-medium">
                                {{ $submission->district ?? '-' }}
                            </dd>
                            <dt class="text-gray-500 text-sm font-medium">
                                {{ __('entity.submission.district') }}
                            </dt>
                        </div>
                        <!-- SubDistrict -->
                        <div>
                            @if(isset($version) && $version->data->subdistrict != $submission->subdistrict)
                            <x-badge color="orange" class="text-sm">
                                {{ $version->data->subdistrict ?? '-' }}
                            </x-badge>
                            @endif
                            <dd class="font-medium">
                                {{ $submission->subdistrict ?? '-' }}
                            </dd>
                            <dt class="text-gray-500 text-sm font-medium">
                                {{ __('entity.submission.subdistrict') }}
                            </dt>
                        </div>
                        <!-- Neighborhood -->
                        <div>
                            @if(isset($version) && $version->data->neighborhood != $submission->neighborhood)
                            <x-badge color="orange" class="text-sm">
                                {{ $version->data->neighborhood ?? '-' }}
                            </x-badge>
                            @endif
                            <dd class="font-medium">
                                {{ $submission->neighborhood ?? '-' }}
                            </dd>
                            <dt class="text-gray-500 text-sm font-medium">
                                {{ __('entity.submission.neighborhood') }}
                            </dt>
                        </div>
                        <!-- Locality -->
                        <div>
                            @if(isset($version) && $version->data->locality != $submission->locality)
                            <x-badge color="orange" class="text-sm">
                                {{ $version->data->locality ?? '-' }}
                            </x-badge>
                            @endif
                            <dd class="font-medium">
                                {{ $submission->locality ?? '-' }}
                            </dd>
                            <dt class="text-gray-500 text-sm font-medium">
                                {{ __('entity.submission.locality') }}
                            </dt>
                        </div>
                        <!-- Alley -->
                        <div>
                            @if(isset($version) && $version->data->alley != $submission->alley)
                            <x-badge color="orange" class="text-sm">
                                {{ $version->data->alley ?? '-' }}
                            </x-badge>
                            @endif
                            <dd class="font-medium">
                                {{ $submission->alley ?? '-' }}
                            </dd>
                            <dt class="text-gray-500 text-sm font-medium">
                                {{ __('entity.submission.alley') }}
                            </dt>
                        </div>
                        <!-- House -->
                        <div>
                            @if(isset($version) && $version->data->house != $submission->house)
                            <x-badge color="orange" class="text-sm">
                                {{ $version->data->house ?? '-' }}
                            </x-badge>
                            @endif
                            <dd class="font-medium">
                                {{ $submission->house ?? '-' }}
                            </dd>
                            <dt class="text-gray-500 text-sm font-medium">
                                {{ __('entity.submission.house') }}
                            </dt>
                        </div>
                    </div>
                </div>
            </div>

            @if($submission->type === \App\Enums\SubmissionType::Retrograduate)
            <!-- Profession -->
            <div class="col-span-2 md:col-span-1">
                <div class="space-y-2">
                    <dt class="text-sm font-medium flex items-center">
                        <x-icon.briefcase class="h-4 me-1" />
                        {{ __('entity.submission.profession') }}
                    </dt>
                    <div class="grid grid-cols-1 lg:grid-cols-2 md:grid-cols-2 gap-5 border-2 bg-gray-100 border-gray-200 p-3 rounded-md">
                        <!-- Profession -->
                        <div>
                            @if(isset($version) && $version->data->profession != $submission->profession)
                            <x-badge color="orange" class="text-sm">
                                {{ $version->data->profession?->name ?? '-' }}
                            </x-badge>
                            @endif
                            <dd class="font-medium flex">
                                @if($submission->profession?->trashed())
                                    <x-icon.circle-x stroke="red" class="h-5 me-1" />
                                @endif
                                {{ $submission->profession?->name ?? '-' }}
                            </dd>
                            <dt class="text-gray-500 text-sm font-medium">
                                {{ __('entity.submission.profession') }}
                            </dt>
                        </div>

                        <!-- workplace -->
                        <div>
                            @if(isset($version) && $version->data->workplace != $submission->workplace)
                            <x-badge color="orange" class="text-sm">
                                {{ $version->data->workplace ?? '-' }}
                            </x-badge>
                            @endif
                            <dd class="font-medium flex">
                                {{ $submission->workplace ?? '-' }}
                            </dd>
                            <dt class="text-gray-500 text-sm font-medium">
                                {{ __('entity.submission.workplace') }}
                            </dt>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Uploaded Documents -->
    <hr>
    @if(isset($version) &&
        ($version->data->photo != $submission->photo ||
        $version->data->identity_front != $submission->identity_front ||
        $version->data->identity_back != $submission->identity_back ||
        $version->data->residence_front != $submission->residence_front ||
        $version->data->residence_back != $submission->residence_back)
    )
    <div id="uploaded-version-documents">
        <h2 class="text-lg font-semibold text-primary mb-5">
            {{ __('entity.submission.uploaded_documents') }}
            <x-badge color="orange" class="text-sm">
                {{ __('entity.submission.printed') }}
            </x-badge>
        </h2>
        <div class="grid grid-cols-1 gap-5 @if($version->data->type === \App\Enums\SubmissionType::Retrograduate) lg:grid-cols-6 @else lg:grid-cols-5 @endif">
            <!-- Personal Photo -->
            <div>
                <dd class="border border-slate-300 rounded-md bg-gray-100 ">
                    <img src="{{ $version->data->photo ?? asset('images/no-photo.png') }}" class="h-60 w-full object-contain" alt="{{ __('entity.submission.personal_photo') }}">
                </dd>
                <dt class="text-gray-500 text-sm font-medium mt-2">
                    {{ __('entity.submission.personal_photo') }}
                </dt>
            </div>

            <!-- National ID Front Side -->
            <div>
                <dd class="border border-slate-300 rounded-md bg-gray-100">
                    <img src="{{ $version->data->identity_front ?? asset('images/no-photo.png') }}" class="h-60 w-full object-contain" alt="{{ __('entity.submission.national_id') }} {{ __('entity.submission.front_side') }}">
                </dd>
                <dt class="text-gray-500 text-sm font-medium mt-2">
                    {{ __('entity.submission.national_id') }}
                    {{ __('entity.submission.front_side') }}
                </dt>
            </div>

            <!-- National ID Back Side -->
            <div>
                <dd class="border border-slate-300 rounded-md bg-gray-100">
                    <img src="{{ $version->data->identity_back ?? asset('images/no-photo.png') }}" class="h-60 w-full object-contain" alt="{{ __('entity.submission.national_id') }} {{ __('entity.submission.back_side') }}">
                </dd>
                <dt class="text-gray-500 text-sm font-medium mt-2">
                    {{ __('entity.submission.national_id') }}
                    {{ __('entity.submission.back_side') }}
                </dt>
            </div>

            @if($version->data->type === \App\Enums\SubmissionType::Retrograduate)
            <!-- Residence Card Front Side -->
            <div>
                <dd class="border border-slate-300 rounded-md bg-gray-100">
                    <img src="{{ $version->data->residence_front ?? asset('images/no-photo.png') }}" class="h-60 w-full object-contain" alt="{{ __('entity.submission.residence_card') }} {{ __('entity.submission.front_side') }}">
                </dd>
                <dt class="text-gray-500 text-sm font-medium mt-2">
                    {{ __('entity.submission.residence_card') }}
                    {{ __('entity.submission.front_side') }}
                </dt>
            </div>

            <!-- Residence Card Back Side -->
            <div>
                <dd class="border border-slate-300 rounded-md bg-gray-100">
                    <img src="{{ $version->data->residence_back ?? asset('images/no-photo.png') }}" class="h-60 w-full object-contain" alt="{{ __('entity.submission.residence_card') }} {{ __('entity.submission.back_side') }}">
                </dd>
                <dt class="text-gray-500 text-sm font-medium mt-2">
                    {{ __('entity.submission.residence_card') }}
                    {{ __('entity.submission.back_side') }}
                </dt>
            </div>
            @endif
        </div>
    </div>
    @endif
    <div id="uploaded-documents">
        <h2 class="text-lg font-semibold text-primary mb-5">
            {{ __('entity.submission.uploaded_documents') }}
            @if(isset($version))
            <x-badge color="blue" class="text-sm">
                {{ __('entity.submission.latest') }}
            </x-badge>
            @endif
        </h2>
        <div class="grid grid-cols-1 gap-5 @if($submission->type === \App\Enums\SubmissionType::Retrograduate) lg:grid-cols-6 @else lg:grid-cols-5 @endif">
            <!-- Personal Photo -->
            <div>
                <dd class="border border-slate-300 rounded-md bg-gray-100 ">
                    <img src="{{ $submission->photo ?? asset('images/no-photo.png') }}" class="h-60 w-full object-contain" alt="{{ __('entity.submission.personal_photo') }}">
                </dd>
                <dt class="text-gray-500 text-sm font-medium mt-2">
                    {{ __('entity.submission.personal_photo') }}
                </dt>
            </div>

            <!-- National ID Front Side -->
            <div>
                <dd class="border border-slate-300 rounded-md bg-gray-100">
                    <img src="{{ $submission->identity_front ?? asset('images/no-photo.png') }}" class="h-60 w-full object-contain" alt="{{ __('entity.submission.national_id') }} {{ __('entity.submission.front_side') }}">
                </dd>
                <dt class="text-gray-500 text-sm font-medium mt-2">
                    {{ __('entity.submission.national_id') }}
                    {{ __('entity.submission.front_side') }}
                </dt>
            </div>

            <!-- National ID Back Side -->
            <div>
                <dd class="border border-slate-300 rounded-md bg-gray-100">
                    <img src="{{ $submission->identity_back ?? asset('images/no-photo.png') }}" class="h-60 w-full object-contain" alt="{{ __('entity.submission.national_id') }} {{ __('entity.submission.back_side') }}">
                </dd>
                <dt class="text-gray-500 text-sm font-medium mt-2">
                    {{ __('entity.submission.national_id') }}
                    {{ __('entity.submission.back_side') }}
                </dt>
            </div>

            @if($submission->type === \App\Enums\SubmissionType::Retrograduate)
            <!-- Residence Card Front Side -->
            <div>
                <dd class="border border-slate-300 rounded-md bg-gray-100">
                    <img src="{{ $submission->residence_front ?? asset('images/no-photo.png') }}" class="h-60 w-full object-contain" alt="{{ __('entity.submission.residence_card') }} {{ __('entity.submission.front_side') }}">
                </dd>
                <dt class="text-gray-500 text-sm font-medium mt-2">
                    {{ __('entity.submission.residence_card') }}
                    {{ __('entity.submission.front_side') }}
                </dt>
            </div>

            <!-- Residence Card Back Side -->
            <div>
                <dd class="border border-slate-300 rounded-md bg-gray-100">
                    <img src="{{ $submission->residence_back ?? asset('images/no-photo.png') }}" class="h-60 w-full object-contain" alt="{{ __('entity.submission.residence_card') }} {{ __('entity.submission.back_side') }}">
                </dd>
                <dt class="text-gray-500 text-sm font-medium mt-2">
                    {{ __('entity.submission.residence_card') }}
                    {{ __('entity.submission.back_side') }}
                </dt>
            </div>
            @endif
        </div>
    </div>

    <!-- Payment -->
    @if(count($submission->payments) > 0)
    <hr>
    <h2 class="text-lg font-semibold text-primary mb-5">
        {{ __('entity.submission.payment') }}
    </h2>

    @foreach ($submission->payments->sortByDesc('date_updated') as $index => $payment)
    <div class="w-full">
        <div class="grid grid-cols-2 lg:grid-cols-7 gap-5 border-2 bg-gray-100 border-gray-200 p-3 rounded-md">
            <!-- Logo -->
            <div>
                <img src="{{ asset($payment->method->getLogo()) }}" alt="{{ $payment->method->getLabel() }}" class="w-16">
            </div>

            <!-- Method -->
            <div>
                <dd class="font-medium">
                    {{ $payment->method->getLabel() }}
                </dd>
                <dt class="text-gray-500 text-sm font-medium">
                    {{ __('entity.payment.method') }}
                </dt>
            </div>

            <!-- Total -->
            <div>
                <dd class="font-medium">
                    {{ number_format($payment->price, 0, '.', ',') }} IQD
                </dd>
                <dt class="text-gray-500 text-sm font-medium">
                    {{ __('entity.payment.total') }}
                </dt>
            </div>

            <!-- Status -->
            <div>
                <dd class="font-medium">
                    <x-badge color="{{ $payment->status->getColor() }}" class="text-sm">
                        {{ $payment->status->getLabel() }}
                    </x-badge>
                </dd>
                <dt class="text-gray-500 text-sm font-medium">
                    {{ __('entity.payment.status') }}
                </dt>
            </div>

            <!-- Transaction ID -->
            <div class="col-span-2">
                <dd class="font-medium">
                    {{ $payment->transaction_id }}
                </dd>
                <dt class="text-gray-500 text-sm font-medium">
                    {{ __('entity.payment.transaction') }}
                </dt>
            </div>

            <div class="font-medium">
                <dd class="font-medium">
                    {{ $payment->date_created->format('Y-m-d H:i') }}
                </dd>
                <dt class="text-gray-500 text-sm font-medium">
                    {{ __('entity.payment.date') }}
                </dt>
            </div>

        </div>
    </div>
    @endforeach
    @endif
</div>

<!-- Change Status Modal -->
@if(isset($version) && $version?->id)
@livewire('change-submission-status-modal', ['submission' => $submission, 'version' => $version ])
@else
@livewire('change-submission-status-modal', ['submission' => $submission])
@endif

<!-- Submission History Modal -->
@livewire('submission-history-modal', ['submission' => $submission])
@endsection

@push('css')
<link href="{{ asset('css/viewer.css') }}" rel="stylesheet">
@endpush

@push('js')
<script src="{{ asset('js/viewer.js') }}"></script>

<script>
    const gallery = new Viewer(document.getElementById('uploaded-documents'));
    if(document.getElementById('uploaded-version-documents')) {
        const versionGallery = new Viewer(document.getElementById('uploaded-version-documents'));
    }

    Livewire.on('statusChanged', (props) => {
        document.getElementById('change-status-btn').remove();

        var badge = document.getElementById('status-badge');
        badge.innerHTML = props.label;

        var regx = new RegExp('\\bbadge-[^ ]*[ ]?\\b', 'g');
        badge.className = badge.className.replace(regx, 'badge-' + props.color + ' ');
    });
</script>
@endpush
