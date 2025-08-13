<?php

namespace App\Http\Livewire;

use App\Actions\Submission\ChangeSubmissionStatusAction;
use App\Enums\SubmissionStatus;
use App\Http\Livewire\Traits\InteractsWithModal;
use App\Models\Registration\Submission;
use App\Models\Registration\SubmissionVersion;
use App\Notifications\SubmissionStatusChanged;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Arr;
use Livewire\Component;
use App\Http\Livewire\Traits\HandlesErrors;


class ChangeSubmissionStatusModal extends Component
{
    use InteractsWithModal, HandlesErrors;

    public Submission $submission;
    public ?SubmissionVersion $version;
    public $currentStatus;
    public $comment = '';

    protected $supportedStatuses = [
        SubmissionStatus::ApprovedVersion,
        SubmissionStatus::Approved,
        SubmissionStatus::ChangeRequest,
        SubmissionStatus::Rejected,
    ];

    protected function rules(): array
    {
        return [
            'currentStatus' => [
                'required',
                'in:' . Arr::join(Arr::pluck($this->supportedStatuses, 'value'), ',')
            ],
            'comment' => ['nullable', 'max:150'],
        ];
    }

    public function mount(Submission $submission, ?SubmissionVersion $version = null): void
    {
        $this->submission = $submission;
        $this->version = $version;
        if (!$this->version?->id) {
            array_shift($this->supportedStatuses);
        }
    }

    public function update(): void
    {
        $this->validate();

        $submission = ChangeSubmissionStatusAction::execute($this->submission, $this->currentStatus, $this->comment, $this->version);

        $this->emit('statusChanged', [
            'label' => $submission->status->getLabel(),
            'color' => $submission->status->getColor(),
        ]);

        try {
            $this->submission->user->notify(new SubmissionStatusChanged($this->submission));
        } catch (\Exception $e) {
            Log::error('Error sending notification: ' . $e->getMessage());
            $this->handleError($e, __('entity.submission.error_sending_notification'));
        }

        $this->closeModal();
        $this->reset('comment', 'currentStatus');
    }

    public function render()
    {
        return view('livewire.change-submission-status-modal');
    }
}
