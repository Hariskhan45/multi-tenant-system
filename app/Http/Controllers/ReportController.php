<?php

namespace App\Http\Controllers;

use App\Enums\SubmissionStatus;
use App\Models\Registration\Submission;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function __invoke()
    {
        $this->authorize('viewAny', Submission::class);

        $directorate = auth()->user()->directorate;

        return view('report', [
            'directorate' => $directorate,
        ]);
    }
}
