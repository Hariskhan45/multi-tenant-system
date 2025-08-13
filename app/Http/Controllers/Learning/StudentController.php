<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Http\Requests\Learning\Student\UpdateStudentRequest;
use App\Models\Learning\Student;
use Filament\Notifications\Notification;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Student::class);
        return view('learning.students.index');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $this->authorize('update', $student);
        return view('learning.students.edit', [
            'student' => $student,
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $this->authorize('update', $student);
        $student->update($request->validated());
        $student->classes()->sync([$student->class_id]);
        Notification::make()
            ->title(__('entity.student.messages.updated'))
            ->success()
            ->duration(5000)
            ->send();

        return redirect()->route('students.index');
    }
}
