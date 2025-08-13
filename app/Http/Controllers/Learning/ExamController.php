<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Models\Learning\Exam;
use App\Models\Learning\ExamStudentAnswer;
use App\Models\Learning\ExamQuestion;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Exam::class);
        return view('learning.exams.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Exam $exam) // Using Route Model Binding
    {
        $this->authorize('view', $exam);

        $className      = $exam->class->name;
        $subjectName    = $exam->subject->name;
        $teacherName    = $exam->teacher->name;
        $questionsCount = $exam->questions->count();
        $answersCount   = $exam->studentAnswers->whereNotNull('complete_date')->count();

        return view('learning.exams.details', [
            'exam' => $exam,
            'className' => $className,
            'subjectName' => $subjectName,
            'teacherName' => $teacherName,
            'questionsCount' => $questionsCount,
            'answersCount' => $answersCount,
        ]);
    }

    /**
     * Display details of the student's answer.
     *
     * @param int $AnswerId
     * @return \Illuminate\Http\Response
     */
    public function StudentAnswer($AnswerId)
    {
        $studentAnswer  = ExamStudentAnswer::with('questionAnswers.question')->findOrFail($AnswerId);
        $exam           = $studentAnswer->exam;
        $student        = $studentAnswer->student;

        return view('learning.exams.student_answer_details', [
                    'studentAnswer' => $studentAnswer,
                    'exam' => $exam,
                    'student' => $student,
                ]);
    }

    /**
     * Display all questions of the specified exam.
     *
     * @param int $examId
     * @return \Illuminate\Http\Response
     */
    public function ExamQuestions($examId)
    {
        $exam = Exam::findOrFail($examId);
        // Fetching all questions related to the exam
        $examQuestions = ExamQuestion::with([
                                        'questionAnswer',
                                        'questionAnswer.studentAnswer'
                                        ])->where('exam_id', $examId)->get();

        return view('learning.exams.exam_questions', [
                    'exam' => $exam,
                    'examQuestions' => $examQuestions
                ]);
    }
}
