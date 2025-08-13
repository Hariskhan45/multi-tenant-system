@props(['maxFileSize' => '1MB', 'maxTotalFileSize' => '2MB', 'acceptedFileTypes' => ['image/jpg', 'image/jpeg', 'image/png', 'application/pdf', 'application/msword']])
<div wire:ignore x-data>
    <input type="file" id="file" multiple>
</div>

@push('js')
    {{-- @vite('resources/js/filepond.js') --}}

    <script src="{{ asset('js/filepond.js') }}"></script>
    <script src="{{ asset('js/filepond-image-preview.js') }}"></script>
    <script src="{{ asset('js/filepond-valdiate-size.js') }}"></script>
    <script src="{{ asset('js/filepond-validate-type.js') }}"></script>

    <script>
        document.addEventListener('alpine:init', () => {
            initFilepond();
        })

        function initFilepond() {
            FilePond.setOptions({
                chunkUploads: true, // enable chunked uploads
                chunkSize: 1000000, // size of chunks in bytes, 1MB in this example
                server: {
                    process: (fileName, file, metadata, load, error, progress, abort, transfer, options) => {
                        @this.upload("{{ $attributes['wire:model.defer'] }}", file, load, error, progress);
                    },
                    revert: (fileName, load) => {
                        @this.removeUpload("{{ $attributes['wire:model.defer'] }}", fileName, load)
                    },
                },
            });

            FilePond.registerPlugin(FilePondPluginImagePreview);
            FilePond.registerPlugin(FilePondPluginFileValidateType);
            FilePond.registerPlugin(FilePondPluginFileValidateSize);

            FilePond.create(document.getElementById('file'), {
                maxFileSize: '{{ $maxFileSize }}',
                maxTotalFileSize: '{{ $maxTotalFileSize }}',
                acceptedFileTypes: @js($acceptedFileTypes)
            });
        }
    </script>
@endpush

@push('css')
    <link href="https://unpkg.com/filepond@^4/dist/filepond.css" rel="stylesheet" />
    <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet" />
@endpush
