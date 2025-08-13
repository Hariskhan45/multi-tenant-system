@extends('layouts.app')

@section('title', __('entity.course.pages.upload_video') . ' : ' . $course->title)

@section('content')
<style>
    /* Progress bar */
.progress-container {
    position: relative;
    width: 100%;
    background-color: #f3f3f3;
    border-radius: 5px;
    overflow: hidden;
}

.progress-fill {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    width: 0;
    background-color: #4caf50;
    transition: width 0.2s, background-color 0.2s;
}

.progress-text {
    width: 100%;
    text-align: center;
    line-height: 30px;
}

/* Upload area */
#uploadArea {
    border: 2px dashed #ccc;
    transition: border-color 0.3s;
}

#uploadArea:hover {
    border-color: #888;
    cursor: pointer;
}

</style>
<div class="container pt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div id="uploadArea" class="text-center p-5">
                        <i class="fa fa-upload mb-3" aria-hidden="true" style="font-size: 2em;"></i>
                        {{ __('entity.course.drop_or_upload') }}
                    </div>

                    <div class="progress-container mt-3" style="height: 25px;">
                        <div class="progress-fill">
                            <span class="progress-text">0%</span>
                        </div>
                    </div>
                    <button id="continueButton" style="display:none;"
                        class="flex justify-center items-center w-full rounded-md border border-transparent px-3 py-2
                        text-sm font-medium leading-4 text-white shadow-sm focus:outline-none focus:ring-2
                        focus:ring-offset-2 bg-primary-600 hover:bg-primary-500 focus:bg-primary-700 focus:ring-offset-primary-700">
                            <div class="flex items-center justify-center space-x-2 w-full"> <!-- This div added to wrap the SVG and the button text -->
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 4V12M12 12L16 8M12 12L8 8M3.5 11C3.5 6.30558 7.30558 2.5 12 2.5C16.6944 2.5 20.5 6.30558 20.5 11C20.5 15.6944 16.6944 19.5 12 19.5C10.0143 19.5 8.17495 18.567 7.05025 16.9289M7.05025 16.9289C6.47487 17.6132 5.76244 18.1701 4.97565 18.5558C3.3797 19.3201 1.5 18.6539 1.5 16.8936C1.5 14.3174 3.5 11 3.5 11H7.05025Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>{{ __('entity.course.continue_upload') }}</span> <!-- Wrapping the button text inside a span for clarity -->
                            </div>
                        </button>
                </div>
                <br>
                <button id="deleteVideo" class="{{ $hasVideo ? '' : 'hidden' }} flex justify-center items-center w-full rounded-md border border-transparent px-3 py-2 text-sm font-medium leading-4 text-white shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 bg-red-600 hover:bg-red-700 disabled:cursor-default disabled:text-gray-300 disabled:bg-red-700 disabled:hover:bg-red-700">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                    {{ __('entity.course.delete_video') }}
                </button>

            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/resumable.js/1.1.0/resumable.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/filament@1.44.0/filament.min.js"></script>

<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    var hadError = false;
    var r = new Resumable({
        target: "{{ route('video.chunk.upload', ['course' => $course->id, 'unit' => $unit->id]) }}",
        fileType: ['mp4'],
        chunkSize: 4 * 1024 * 1024,
        simultaneousUploads: 3,
        query:{_token:'{{ csrf_token() }}'} ,// CSRF token
        headers: {
            'Accept' : 'application/json'
        },
        maxChunkRetries: 3,  // Max retries before giving up
        chunkRetryInterval: 5000,  // Retry after 2 seconds
        testChunks: false,
    });

    r.assignDrop(document.getElementById('uploadArea'));
    r.assignBrowse(document.getElementById('uploadArea'));

    r.on('fileAdded', function(file) {
        showProgress();
        r.upload();
    });

    r.on('fileProgress', function(file) {
        updateProgress(Math.floor(file.progress() * 100));
    });

    r.on('fileSuccess', function(file, response) {
        document.getElementById('deleteVideo').classList.remove('hidden');
        hadError = false;
        new Notification()
            .title("{{ __('entity.course.upload_complete') }}")
            .success()
            .duration(5000)
            .send();
    });

    r.on('complete', function() {
        if (!hadError) {
            document.getElementById('deleteVideo').classList.remove('hidden');
        }
    });
    r.on('error', function(file, message) {
        if (file.chunkRetries === r.opts.maxChunkRetries) {
            r.pause();
            document.getElementById('continueButton').style.display = 'block';
            document.getElementById('deleteVideo').classList.add('hidden');
        } else {
            resetProgress(); // Reset progress on error
            hadError = true;

            new Notification()
                .title("{{ __('entity.course.messages.there_was_something_wrong') }}")
                .warning()
                .duration(5000)
                .send();
        }
    });

    // Bind the 'continue' button
    document.getElementById('continueButton').addEventListener('click', function() {
        document.getElementById('continueButton').style.display = 'none';
        r.upload(); // Resume the upload
    });

    function showProgress() {
        document.querySelector('.progress-container').style.display = "block"; // Make sure progress bar is visible
        var progressFill = document.querySelector(".progress-fill");
        progressFill.style.width = '0%';
        document.querySelector('.progress-text').innerText = '0%';
    }

    function updateProgress(value) {
        var progressFill = document.querySelector(".progress-fill");

        if (value > 75) {
            progressFill.style.backgroundColor = "#4caf50";  // Green
        } else if (value > 50) {
            progressFill.style.backgroundColor = "#ffcc00";  // Yellow
        } else {
            progressFill.style.backgroundColor = "#ff6f00";  // Orange
        }

        progressFill.style.width = `${value}%`;
        document.querySelector('.progress-text').innerText = `${value}%`;
    }

    function resetProgress() {
        var progressFill = document.querySelector(".progress-fill");
        progressFill.style.backgroundColor = "#f3f3f3";
        progressFill.style.width = '0%';
        document.querySelector('.progress-text').innerText = '0%';
    }

    function hideProgress() {
        document.querySelector('.progress-container').style.display = "none";
    }

    function hideToast(element) {
        element.style.display = "none";
    }

    function hideDeleteButton() {
        document.getElementById('deleteVideo').classList.add('hidden');
    }

    $('#deleteVideo').click(function() {
        r.removeFile(r.files[0]);

        let unitId = "{{ $unit->id }}";  // Fetch the unit ID from the Laravel template variable
        if (unitId) {
            $.ajax({
                url: "{{ route('video.delete') }}",
                type: "POST",
                data: {
                    unitId: unitId,  // Send the unit ID to the server
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        new Notification()
                            .title("{{ __('entity.course.video_deleted_successfully') }}")
                            .success()
                            .duration(5000)
                            .send();
                        resetProgress();
                        hideDeleteButton(); // hide the delete button
                    } else {
                       new Notification()
                                .title("{{ __('entity.course.messages.there_was_something_wrong') }}")
                                .warning()
                                .duration(5000)
                                .send();
                    }
                },
                error: function() {
                    new Notification()
                                .title("{{ __('entity.course.messages.there_was_something_wrong') }}")
                                .warning()
                                .duration(5000)
                                .send();
                }
            });
    }
    });
</script>
@endsection
