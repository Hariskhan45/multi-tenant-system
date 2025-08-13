<?php

namespace App\Http\Livewire;

use App\Http\Livewire\Traits\InteractsWithModal;
use App\Models\Registration\Submission;
use Livewire\Component;
use Illuminate\Support\Facades\Log;
use App\Http\Livewire\Traits\HandlesErrors;


class SubmissionHistoryModal extends Component
{
    use InteractsWithModal, HandlesErrors;

    public Submission $submission;
    public $histories = [];

    protected $listeners = [
        'statusChanged' => 'loadHistories'
    ];

    public function mount(Submission $submission)
    {
        $this->submission = $submission;
    }

    public function loadHistories()
    {
        try {
            $this->histories = $this->submission->histories()->with('admin:id,name')->orderBy('changed_at', 'desc')->get();
        } catch (\Exception $e) {
            Log::error('Error loading submission histories: ' . $e->getMessage());
            $this->handleError($e, __('entity.submission.error_loading_histories'));
        }
    }

    public function render()
    {
        return view('livewire.submission-history-modal');
    }
}
