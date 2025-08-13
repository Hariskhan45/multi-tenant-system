<?php

namespace App\Jobs;

use App\Imports\SchoolImport;
use App\Models\Registration\Directorate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Exception;

class ImportSchools implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    /**
     * Create a new job instance.
     */
    protected $directorate;
    protected $file;

    public function __construct(Directorate $directorate, $file)
    {
        $this->directorate = $directorate;
        $this->file = $file;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Get the full path to the file
        $path = Storage::disk('local')->path($this->file);
        Excel::import(new SchoolImport($this->directorate), $path);
        Storage::disk('local')->delete($this->file);
    }



    public function failed(Exception $exception)
    {
        Storage::disk('local')->delete($this->file);
    }

}
