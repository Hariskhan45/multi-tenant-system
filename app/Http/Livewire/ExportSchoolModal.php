<?php

namespace App\Http\Livewire;

use App\Exports\SchoolExport;
use App\Http\Livewire\Traits\InteractsWithModal;
use App\Models\Registration\Directorate;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Livewire\Traits\HandlesErrors;

class ExportSchoolModal extends Component
{
    use InteractsWithModal, HandlesErrors;

    public $directorates = [];
    public $directorate_id = '';

    public function mount(): void
    {
        try {
            $this->directorates = Directorate::has('schools')->get();
        } catch (\Exception $e) {
            Log::error('Error fetching directorates: ' . $e->getMessage());
            $this->handleError($e, __('entity.directorate.messages.error_fetching'));
        }
    }

    protected function rules(): array
    {
        return [
            'directorate_id' => [
                'required',
                'min:1',
            ],
        ];
    }


    public function export()
    {
       try {
            $this->validate();
            $directorate = Directorate::findOrFail($this->directorate_id);
            $this->closeModal();
            return Excel::download(new SchoolExport($directorate), $directorate->name . '-' . Carbon::now()->format('Y-m-d H:i:s') . '.xlsx');
        } catch (\Exception $e) {
            Log::error('Error exporting school data: ' . $e->getMessage());
            $this->handleError($e, __('entity.school.messages.error_fetching_schools'));
        }
    }

    public function render()
    {
        return view('livewire.export-school-modal');
    }
}
