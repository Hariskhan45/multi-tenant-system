<?php

namespace App\Http\Controllers;

use App\Http\Requests\School\CreateSchoolRequest;
use App\Http\Requests\School\ImportSchoolRequest;
use App\Http\Requests\School\UpdateSchoolRequest;
use App\Jobs\ImportSchools;
use App\Models\Registration\Directorate;
use App\Models\Registration\School;
use Queue;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Validators\ValidationException;

class SchoolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', School::class);

        return view('schools.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', School::class);

        return view('schools.create', [
            'directorates' => Directorate::CurrentUser()->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateSchoolRequest $request)
    {
        School::create($request->validated());

        return redirect()->route('schools.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(School $school)
    {
        $this->authorize('update', $school);

        return view('schools.edit', [
            'school' => $school,
            'directorates' => Directorate::CurrentUser()->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSchoolRequest $request, School $school)
    {
        $school->update($request->validated());

        return redirect()->route('schools.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(School $school)
    {
        $this->authorize('delete', $school);

        $school->delete();

        return redirect()->route('schools.index');
    }

    /**
     * Display a listing of the deleted resource.
     */
    public function trash()
    {
        $this->authorize('viewAny', School::class);

        return view('schools.trash');
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore($id)
    {
        $school = School::withTrashed()->findOrFail($id);

        $this->authorize('delete', $school);

        // Check if the item is soft deleted
        if ($school->trashed()) {
            $school->restore();
        }

        return redirect()->back();
    }


    /**
     * import a Schools in Excel.
     */
    public function import()
    {
        $this->authorize('create', School::class);
        if(!Queue::size('importSchools')){
            return view('schools.import', [
                'directorates' => Directorate::CurrentUser()->get(),
            ]);
        } else {
            return redirect()->route('schools.index')->with('error', __('entity.school.import_error'));
        }

    }

    // importFile
    public function importFile(ImportSchoolRequest $request)
    {
        $this->authorize('create', School::class);
        if(Queue::size('importSchools')){
            return redirect()->route('schools.index')->with('error', __('entity.school.import_error'));
        }
        $directorate = Directorate::findOrFail($request->directorate_id);
        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();  // Get file extension

        $path = Storage::disk('local')->putFileAs('tmp', $file, "schools." . $extension);
        try {
            ImportSchools::dispatch($directorate, $path)->onQueue('importSchools');
        } catch (ValidationException $e) {
            Storage::disk('local')->delete($path);
            $failures = $e->failures();
            // handle or display the errors here
            return back()->with('errorsfile', $failures);
        }
        return redirect()->route('schools.index');
    }
}
