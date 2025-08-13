<a href="{{ $route }}" @if($openInNewTab) target="_blank" @endif
class=" flex justify-center items-center w-full rounded-md border border-transparent px-3 py-2
text-sm font-medium leading-4 text-white shadow-sm focus:outline-none focus:ring-2
focus:ring-offset-2 bg-primary-600 hover:bg-primary-500 focus:bg-primary-700 focus:ring-offset-primary-700">
         <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg" class="mr-2">
            <path d="M21 12v8a2 2 0 01-2 2H5a2 2 0 01-2-2v-8m4-6l5-5 5 5m-5-5v12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
    {{ __('entity.course.pages.upload_video') }}
</a>
