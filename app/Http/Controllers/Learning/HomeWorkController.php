<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Models\Learning\HomeWork;

class HomeWorkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', HomeWork::class);
        return view('learning.homeWorks.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(HomeWork $homeWork)
    {
        $this->authorize('view', $homeWork);
        $submissions = $homeWork->homeWorkSubmissions;

        $className = $homeWork->class->name;
        $subjectName = $homeWork->subject->name;
        $teacherName = $homeWork->teacher->name;

        return view('learning.homeWorks.details', [
            'homeWork' => $homeWork,
            'submissions' => $submissions,
            'className' => $className,
            'subjectName' => $subjectName,
            'teacherName' => $teacherName,
        ]);
    }
}
