<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;

use App\Models\Learning\Book;
use App\Models\Learning\Course;
use App\Models\Learning\EClass;
use App\Models\Learning\Student;
use App\Models\Learning\Teacher;
use App\Models\Registration\Admin;
use App\Policies\Learning\BookPolicy;
use App\Policies\Learning\ClassPolicy;
use App\Policies\Learning\CoursePolicy;
use App\Policies\Learning\StudentPolicy;
use App\Policies\Learning\TeacherPolicy;
use App\Models\Learning\HomeWork;
use App\Policies\Learning\HomeWorkPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Policies\Learning\AnnouncementPolicy;
use App\Models\Learning\Announcement;
use App\Models\Learning\AnnouncementLabel;
use App\Policies\Learning\AnnouncementLabelPolicy;
use App\Models\Learning\Event;
use App\Policies\Learning\EventPolicy;
use App\Models\Learning\Exam;
use App\Policies\Learning\ExamPolicy;


class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        EClass::class => ClassPolicy::class,
        Course::class => CoursePolicy::class,
        Book::class => BookPolicy::class,
        Student::class => StudentPolicy::class,
        Teacher::class => TeacherPolicy::class,
        Announcement::class => AnnouncementPolicy::class,
        HomeWork::class => HomeWorkPolicy::class,
        AnnouncementLabel::class => AnnouncementLabelPolicy::class,
        Event::class => EventPolicy::class,
        Exam::class => ExamPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::before(function (Admin $admin, $ability) {
            return $admin->hasRole('superadmin') ? true : null;
        });
    }
}
