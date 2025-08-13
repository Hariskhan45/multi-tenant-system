<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Http\Requests\Learning\Class\CreateClassRequest;
use App\Http\Requests\Learning\Class\UpdateClassRequest;
use App\Models\Learning\AcademicYear;
use App\Models\Learning\Directorate;
use App\Models\Learning\EClass;
use App\Models\Learning\Stage;
use Filament\Notifications\Notification;

class ClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', EClass::class);
        return view('learning.classes.index');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', EClass::class);
        $directories = Directorate::CurrentUser()->get();
        return view('learning.classes.create', [
            'directorates' => $directories,
            'stages' => Stage::get(),
        ]);
    }


    /**
     * Store a newly created resource in db.
     */
    public function store(CreateClassRequest $request)
    {
        $body = $request->validated();
        $this->authorize('store', [EClass::class, $body['directorate_id']] );
        $acy = AcademicYear::where('active', true)->first();
        $body['academic_year_id'] = $acy->id;
        EClass::create($body);
        Notification::make()
            ->title(__('entity.class.messages.created'))
            ->success()
            ->duration(5000)
            ->send();
        return redirect()->route('classes.index');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EClass $class)
    {
        $this->authorize('view', $class);

        $directories = Directorate::CurrentUser()->get();

        return view('learning.classes.edit', [
            'class' => $class,
            'directorates' =>  $directories,
            'stages' => Stage::get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClassRequest $request, EClass $class)
    {
        $this->authorize('update', $class);

        $class->update($request->validated());

        Notification::make()
                    ->title(__('entity.class.messages.updated'))
                    ->success()
                    ->duration(5000)
                    ->send();

        return redirect()->route('classes.index');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EClass $class)
    {
        $this->authorize('delete', $class);

        $class->delete();

        Notification::make()
                    ->title(__('entity.class.messages.deleted'))
                    ->success()
                    ->duration(5000)
                    ->send();

        return redirect()->route('classes.index');
    }
}
