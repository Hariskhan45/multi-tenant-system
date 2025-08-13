<?php

namespace App\Actions\Submission;

use App\Enums\SubmissionStatus;
use App\Models\Registration\Submission;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class ChangeSubmissionStatusAction
{
    public static function execute(Submission $submission, $status, $comment = null, $version = null): Submission
    {
        Gate::authorize('update', $submission);

        if (!$submission->status->canChange()) {
            return $submission;
        }

        if ($status == SubmissionStatus::ApprovedVersion->value) {
            if ($version) {
                $originalDataJson = $version->getRawOriginal('data');
                $data = json_decode($originalDataJson, true);

                $attributes = Arr::except($data, ['id', 'user_id', 'status', 'code', 'document_list', 'prev_stage_id', 'last_edu_doc', 'date_created', 'date_updated', 'date_deleted', 'approved_version_id']);

                foreach ($attributes as $key => $val) {
                    $submission->setAttribute($key, $val);
                }

                $submission->approved_version_id = $version->id;
            }
            $submission->status = SubmissionStatus::Approved->value;
        } else {
            $submission->status = $status;
        }

        $submission->save();

        $submission->histories()->create([
            'status' => $submission->status,
            'comment' => $comment,
            'changed_at' => now(),
            'admin_id' => auth()->id(),
        ]);

        return $submission;
    }
}
