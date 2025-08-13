<?php

namespace App\Http\Controllers;

use App\Http\Requests\Subject\CreateSubjectRequest;
use App\Http\Requests\Subject\UpdateSubjectRequest;
use App\Models\Registration\Stage;
use App\Models\Registration\Subject;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Subject::class);

        return view('subjects.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Subject::class);

        return view('subjects.create', [
            'stages' => Stage::get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateSubjectRequest $request)
    {
        Subject::create($request->validated());

        return redirect()->route('subjects.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        $this->authorize('update', $subject);

        return view('subjects.edit', [
            'subject' => $subject,
            'stages' => Stage::get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSubjectRequest $request, Subject $subject)
    {
        $subject->update($request->validated());

        return redirect()->route('subjects.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subject $subject)
    {
        $this->authorize('delete', $subject);

        $subject->delete();

        return redirect()->route('subjects.index');
    }

    /**
     * Display a listing of the deleted resource.
     */
    public function trash()
    {
        $this->authorize('viewAny', Subject::class);

        return view('subjects.trash');
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore($id)
    {
        $subject = Subject::withTrashed()->findOrFail($id);

        $this->authorize('delete', $subject);

        // Check if the item is soft deleted
        if ($subject->trashed()) {
            $subject->restore();
        }

        return redirect()->back();
    }
}
