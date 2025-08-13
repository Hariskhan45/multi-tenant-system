<?php

namespace App\Http\Controllers;

use App\Enums\SubmissionType;
use App\Http\Requests\Stage\CreateStageRequest;
use App\Http\Requests\Stage\UpdateStageRequest;
use App\Models\Registration\Plan;
use App\Models\Registration\Stage;

class StageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Stage::class);

        return view('stages.index');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stage $stage)
    {
        $this->authorize('update', $stage);

        return view('stages.edit', [
            'stage' => $stage,
            'homeschooler_plan' => $stage->plans()->where('submission_type', SubmissionType::HomeSchooler)->first(),
            'retrograduate_plan' => $stage->plans()->where('submission_type', SubmissionType::Retrograduate)->first(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStageRequest $request, Stage $stage)
    {
        $stage->update($request->validated());

        $stage->plans()->updateOrCreate(
            ['submission_type' => SubmissionType::HomeSchooler],
            ['price' => $request->homeschooler_price]
        );

        $stage->plans()->updateOrCreate(
            ['submission_type' => SubmissionType::Retrograduate],
            ['price' => $request->retrograduate_price]
        );

        return redirect()->route('stages.index');
    }
}
