<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Learning\Directorate;
use App\Models\Learning\EClass;
use Illuminate\Support\Facades\Log;
use App\Http\Livewire\Traits\HandlesErrors;

class StudentForm extends Component
{
    use HandlesErrors;
    public $student;
    public $directorateId;
    public $classes = [];
    public $submissionDetails;

    public function mount($student = null) {
        $this->student = $student;

        if ($student) {
            $this->directorateId = $student->directorate_id;
            $this->submissionDetails = $student->submission;
        }

        $this->fetchClasses();
    }

    public function fetchClasses() {
        try {
            if ($this->directorateId) {
                $this->classes =  EClass::where([
                    ['directorate_id', $this->directorateId],
                    ['stage_id', $this->student->class->stage_id],
                ])->with('stage')->get();
            }
        } catch (\Exception $e) {
            Log::error('Error fetching classes: ' . $e->getMessage());
            $this->handleError($e, __('entity.class.messages.error_fetching_classes'));
        }
    }

    public function updatedDirectorateId($value)
    {
        // This method is called ONLY when `directorateId` is updated
        $this->fetchClasses();
    }

    public function render()
    {
        try {
            $directorates = Directorate::CurrentUser()->get();
            return view('livewire.student-form', compact('directorates'));
        } catch (\Exception $e) {
            Log::error('Error fetching directorates: ' . $e->getMessage());
            $this->handleError($e, __('entity.directorate.messages.error_fetching'));
        }
    }
}
