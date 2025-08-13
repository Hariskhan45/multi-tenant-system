<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Models\Learning\Directorate;
use App\Models\Learning\Teacher;
use Filament\Notifications\Notification;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Teacher::class);
        return view('learning.teachers.index');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        $this->authorize('update', $teacher);
        $directories = Directorate::CurrentUser()->get();

        return view('learning.teachers.edit', [
            'teacher' => $teacher,
            'directorates' =>  $directories,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Teacher::class);
        return view('learning.teachers.create');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        $this->authorize('delete', Teacher::class);
        $teacher->user->delete();
        $teacher->delete();

        Notification::make()
            ->title(__('entity.teacher.messages.deleted'))
            ->success()
            ->duration(5000)
            ->send();

        return redirect()->route('teachers.index');
    }
}
