<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;

class AcademicYearController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('learning.academicYears.index');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('learning.academicYears.create');
    }



     /**
     * store new resource.
     */
    public function store()
    {
        return view('learning.academicYears.create');
    }

}
