<div class="flex flex-col justify-center space-y-5">
    <!-- Name -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="name" required>{{ __('entity.student.name') }}</x-input.label>
        <x-input name="name" id="name" autofocus autocomplete="off" value="{{ $student->name ?? old('name') }}" />
        @error('name')
        <x-input.error>{{ $message }}</x-input.error>
        @enderror
    </x-input.group>

    <!-- directorate -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="directorate">{{ __('entity.directorate.directorate') }}</x-input.label>
        <x-select name="directorate_id" id="directorate" wire:model="directorateId" wire:change="fetchClasses">
            @foreach ($directorates as $directorate)
            <option value="{{ $directorate->id }}" {{ isset($student) && $student->directorate_id == $directorate->id ? 'selected' : '' }}>
                {{ $directorate->name }}
            </option>
            @endforeach
        </x-select>
        @error('directorate_id')
            <x-input.error>{{ $message }}</x-input.error>
        @enderror
    </x-input.group>

    <!-- class -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="class">{{__('entity.stage.stage') .' - ' .__('entity.class.class')}}</x-input.label>
        <x-select name="class_id" id="class">
            @foreach ($classes as $class)
            <option value="{{ $class->id }}" {{ isset($student) && $student->class_id == $class->id ? 'selected' : '' }}>
                {{ $class->stage->name . ' - ' .$class->name }}
            </option>
            @endforeach
        </x-select>
        @error('class_id')
            <x-input.error>{{ $message }}</x-input.error>
        @enderror
    </x-input.group>

    <!-- Submission Details -->

    <!-- Gender -->
    <div class="p-4 space-y-6 bg-white shadow-lg rounded-lg">

        <div class="col-span-2 space-y-4">

            <!-- Gender -->
            <div class="flex items-center justify-between border-b pb-2">
                <dt class="text-gray-500 text-sm font-medium">{{ __('entity.submission.gender') }}</dt>
                <dd class="font-medium text-lg">{{ $submissionDetails->gender->getLabel() }}</dd>
            </div>

            <!-- Full Name with Avatar -->
            <div class="flex items-center justify-between border-b pb-2 space-x-4">
                @if ($submissionDetails->photo)
                <img src="{{ $submissionDetails->photo }}" class="w-16 h-16 rounded-full shadow-sm object-cover">
                @else
                <x-icon.avatar class="w-16" />
                @endif
                <div class="flex-1">
                    <dt class="text-gray-500 text-sm font-medium">{{ __('entity.submission.name') }}</dt>
                    <dd class="font-medium text-lg">{{ $submissionDetails->getFullName() }}</dd>
                </div>
            </div>

            <!-- Mother Name -->
            <div class="flex items-center justify-between border-b pb-2">
                <dt class="text-gray-500 text-sm font-medium">{{ __('entity.submission.mother_name') }}</dt>
                <dd class="font-medium text-lg">{{ $submissionDetails->getMotherFullName() }}</dd>
            </div>

            <!-- Birth Date -->
            <div class="flex items-center justify-between border-b pb-2">
                <dt class="text-gray-500 text-sm font-medium">{{ __('entity.submission.birth_date') }}</dt>
                <dd class="font-medium text-lg">{{ $submissionDetails->birth_date->format('Y-m-d') }}</dd>
            </div>

            <!-- Phone -->
            <div class="flex items-center justify-between border-b pb-2">
                <dt class="text-gray-500 text-sm font-medium">{{ __('entity.submission.phone') }}</dt>
                <dd class="font-medium text-lg ltr rtl:text-right">{{ $submissionDetails->user?->phone ?? '-' }}</dd>
            </div>

        </div>

        <!-- School -->
        <div class="space-y-4 mt-4">
            <dt class="text-sm font-medium flex items-center mb-2">
                <x-icon.school class="h-5 text-blue-500 mr-2" />
                {{ __('entity.submission.school') }}
            </dt>
            <!-- Previous School -->
            <div class="grid grid-cols-1 lg:grid-cols-2 md:grid-cols-2 gap-5 p-4 bg-gray-100 rounded-md shadow-sm">
                <div class="col-span-2 flex items-center">
                    @if($submissionDetails->school?->trashed())
                    <x-icon.circle-x stroke="red" class="h-5 mr-2" />
                    @elseif(!$submissionDetails->school)
                    <x-icon.pen stroke="orange" class="h-5 mr-2" />
                    @endif
                    <div>
                        <dd class="font-medium text-lg">{{ $submissionDetails->school?->name ?? $submissionDetails->school_name ?? '-' }}</dd>
                        <dt class="text-gray-500 text-sm font-medium mt-1">{{ __('entity.submission.prev_school') }}</dt>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-span-2">
            <div class="space-y-2">
                <dt class="text-sm font-medium flex items-center">
                    <x-icon.pin class="h-4 me-1" />
                    {{ __('entity.submission.address') }}
                </dt>
                <div class="grid grid-cols-1 lg:grid-cols-6 md:grid-cols-2 gap-5 border-2 bg-gray-100 border-gray-200 p-3 rounded-md">
                    <!-- District -->
                    <div>
                        <dd class="font-medium">
                            {{ $submissionDetails->district ?? '-' }}
                        </dd>
                        <dt class="text-gray-500 text-sm font-medium">
                            {{ __('entity.submission.district') }}
                        </dt>
                    </div>
                    <!-- SubDistrict -->
                    <div>
                        <dd class="font-medium">
                            {{ $submissionDetails->subdistrict ?? '-' }}
                        </dd>
                        <dt class="text-gray-500 text-sm font-medium">
                            {{ __('entity.submission.subdistrict') }}
                        </dt>
                    </div>
                    <!-- Neighborhood -->
                    <div>
                        <dd class="font-medium">
                            {{ $submissionDetails->neighborhood ?? '-' }}
                        </dd>
                        <dt class="text-gray-500 text-sm font-medium">
                            {{ __('entity.submission.neighborhood') }}
                        </dt>
                    </div>
                    <!-- Locality -->
                    <div>
                        <dd class="font-medium">
                            {{ $submissionDetails->locality ?? '-' }}
                        </dd>
                        <dt class="text-gray-500 text-sm font-medium">
                            {{ __('entity.submission.locality') }}
                        </dt>
                    </div>
                    <!-- Alley -->
                    <div>
                        <dd class="font-medium">
                            {{ $submissionDetails->alley ?? '-' }}
                        </dd>
                        <dt class="text-gray-500 text-sm font-medium">
                            {{ __('entity.submission.alley') }}
                        </dt>
                    </div>
                    <!-- House -->
                    <div>
                        <dd class="font-medium">
                            {{ $submissionDetails->house ?? '-' }}
                        </dd>
                        <dt class="text-gray-500 text-sm font-medium">
                            {{ __('entity.submission.house') }}
                        </dt>
                    </div>
                </div>
            </div>
        </div>

    </div>

        <!-- Personal Photo -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- Personal Photo -->
            <div>
                <dd class="border border-slate-300 rounded-md bg-gray-100">
                    <img src="{{ $submissionDetails->photo ?? asset('images/no-photo.png') }}" class="h-60 w-full object-contain" alt="{{ __('entity.submission.personal_photo') }}">
                </dd>
                <dt class="text-gray-500 text-sm font-medium mt-2">{{ __('entity.submission.personal_photo') }}</dt>
            </div>

            <!-- National ID Front Side -->
            <div>
                <dd class="border border-slate-300 rounded-md bg-gray-100">
                    <img src="{{ $submissionDetails->identity_front ?? asset('images/no-photo.png') }}" class="h-60 w-full object-contain" alt="{{ __('entity.submission.national_id') }} {{ __('entity.submission.front_side') }}">
                </dd>
                <dt class="text-gray-500 text-sm font-medium mt-2">{{ __('entity.submission.national_id') }} {{ __('entity.submission.front_side') }}</dt>
            </div>

            <!-- National ID Back Side -->
            <div>
                <dd class="border border-slate-300 rounded-md bg-gray-100">
                    <img src="{{ $submissionDetails->identity_back ?? asset('images/no-photo.png') }}" class="h-60 w-full object-contain" alt="{{ __('entity.submission.national_id') }} {{ __('entity.submission.back_side') }}">
                </dd>
                <dt class="text-gray-500 text-sm font-medium mt-2">{{ __('entity.submission.national_id') }} {{ __('entity.submission.back_side') }}</dt>
            </div>
        </div>


</div>
