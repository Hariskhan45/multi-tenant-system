<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DirectorateController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Learning\BookController;
use App\Http\Controllers\Learning\ClassController;
use App\Http\Controllers\Learning\StudentController;
use App\Http\Controllers\Learning\CourseController;
use App\Http\Controllers\Learning\TeacherController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\StageController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Learning\HomeWorkController;
use App\Http\Controllers\Learning\AnnouncementController;
use App\Http\Controllers\Learning\AnnouncementLabelController;
use App\Http\Controllers\Learning\EventsController;
use App\Http\Controllers\Learning\ExamController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware(['auth'])->group(function () {
    Route::get('/', HomeController::class)->name('home');

    Route::get('set/{locale}', function ($locale) {
        if (array_key_exists($locale, Config::get('languages.available'))) {
            Session::put('applocale', $locale);
        }
        return Redirect::back();
    })->name('set-locale');

    Route::resource('submissions', SubmissionController::class, ['only' => ['index', 'show']]);
    Route::get('submissions/version/{version}', [SubmissionController::class, 'version'])->name('submissions.version');
    Route::resource('roles', RoleController::class, ['except' => ['show']]);
    Route::resource('admins', AdminController::class, ['except' => ['show']]);
    Route::get('admins/trash', [AdminController::class, 'trash'])->name('admins.trash');
    Route::post('admins/{id}/restore', [AdminController::class, 'restore'])->name('admins.restore');
    Route::resource('directorates', DirectorateController::class, ['except' => ['show', 'create', 'store', 'destroy']]);
    //Route::get('directorates/trash', [DirectorateController::class, 'trash'])->name('directorates.trash');
    //Route::post('directorates/{id}/restore', [DirectorateController::class, 'restore'])->name('directorates.restore');
    Route::resource('stages', StageController::class, ['except' => ['show', 'create', 'store', 'destroy']]);
    //Route::get('stages/trash', [StageController::class, 'trash'])->name('stages.trash');
    //Route::post('stages/{id}/restore', [StageController::class, 'restore'])->name('stages.restore');
    Route::resource('schools', SchoolController::class, ['except' => ['show']]);
    Route::get('schools/trash', [SchoolController::class, 'trash'])->name('schools.trash');
    Route::get('schools/export', [SchoolController::class, 'export'])->name('schools.export');
    Route::get('schools/import', [SchoolController::class, 'import'])->name('schools.import');
    Route::post('schools/import', [SchoolController::class, 'importFile'])->name('schools.import.save');
    Route::post('schools/{id}/restore', [SchoolController::class, 'restore'])->name('schools.restore');

    Route::resource('subjects', SubjectController::class, ['except' => ['show']]);
    Route::get('subjects/trash', [SubjectController::class, 'trash'])->name('subjects.trash');
    Route::post('subjects/{id}/restore', [SubjectController::class, 'restore'])->name('subjects.restore');

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('profile/verify-mfa', [ProfileController::class, 'verifyMFA'])->name('profile.mfa.verify');
    Route::post('profile/start-mfa-setup', [ProfileController::class, 'startMfaSetup'])->name('profile.startMfaSetup');
    Route::post('profile/disable-mfa', [ProfileController::class, 'disableMFA'])->name('profile.disableMfa');

    Route::get('mfa', [ProfileController::class, 'showMFAForm'])->name('mfa.form');

    // ... Other routes ...

    Route::get('report', ReportController::class)->name('report');

    // Route::get('/admins/mfa-setup', [ProfileController::class, 'showMFAForm'])->name('admin.mfa.setup');
    // Route::post('/admins/mfa-setup', [ProfileController::class, 'verifyMFA']);

    Route::prefix("learning")->group(function () {
        // Route::resource('academicYears', AcademicYearController::class);
        Route::resource('classes', ClassController::class, ['except' => ['show']]);
        Route::resource('homeWorks', HomeWorkController::class, ['only' => ['index', 'show']]);
        Route::resource('announcements', AnnouncementController::class);
        Route::get('announcement-board', [AnnouncementController::class, 'board'])->name('announcement.board.index');
        Route::resource('announcement-labels', AnnouncementLabelController::class);
        Route::get('announcement-blog/{id}', [AnnouncementController::class, 'blog'])->name('announcement.blog.show');
        Route::resource('students', StudentController::class, ['except' => ['show', 'delete']]);
        Route::resource('events', EventsController::class);
        Route::resource('exams', ExamController::class, ['only' => ['index', 'show']]);
        Route::resource('teachers', TeacherController::class, ['except' => ['show']]);
        Route::get('student-answer/{AnswerId}', [ExamController::class, 'StudentAnswer'])->name('student.answer');
        Route::get('exam-questions/{examId}', [ExamController::class, 'ExamQuestions'])->name('all.exam.questions');
        Route::resource('courses', CourseController::class, ['except' => ['show']]);
        Route::get('courses/trash', [CourseController::class, 'trash'])->name('courses.trash');
        Route::post('courses/{id}/restore', [CourseController::class, 'restore'])->name('courses.restore');
        Route::get('courses/unit/{unit}/edit', [CourseController::class, 'unit'])->name('courses.unit');

        Route::get('courses/{course}/units/{unit}/upload-video', [CourseController::class, 'index_video_upload'])->name('video.upload');
        Route::match(['get', 'post'], '/video/chunk/upload/{course}/{unit}', [CourseController::class, 'storeChunk'])->name('video.chunk.upload');

        Route::resource('books', BookController::class, ['except' => ['show']]);
        Route::get('books/trash', [BookController::class, 'trash'])->name('books.trash');
        Route::post('books/{id}/restore', [BookController::class, 'restore'])->name('books.restore');

        Route::post('/video/delete', [CourseController::class, 'delete'])->name('video.delete');
    });
});

if (!app()->environment('production')) {
    Route::prefix('command')->name('command.')->group(function () {
        // Not Enable on Production
        Route::get('migrate', function () {
            $exitCode = Artisan::call('migrate', [
                '--force' => true,
            ]);
            return $exitCode;
        })->name('migrate');

        Route::get('seed/all', function () {
            $exitCode = Artisan::call('db:seed', [
                '--force' => true,
            ]);
            return $exitCode;
        })->name('seed.all');
    });
}
