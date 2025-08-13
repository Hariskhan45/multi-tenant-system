<button wire:click.prevent="retryTranscoding"
        class="flex justify-center items-center w-full rounded-md border border-transparent px-3 py-2
        text-sm font-medium leading-4 text-white shadow-sm focus:outline-none focus:ring-2
        focus:ring-offset-2 bg-primary-600 hover:bg-primary-500 focus:bg-primary-700 focus:ring-offset-primary-700">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-refresh mr-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4"></path>
            <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4"></path>
         </svg> {{ __('entity.course.retry_transcoding') }}
</button>
