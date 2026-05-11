<?php

use App\Http\Controllers\MaterialViewController;
use App\Livewire\Admin\AcademicManager;
use App\Livewire\Admin\CourseManager;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\EnrollmentManager;
use App\Livewire\Admin\MaterialManager;
use App\Livewire\Admin\PathwayManager;
use App\Livewire\Admin\RoleManager;
use App\Livewire\Admin\StudentApproval;
use App\Livewire\Admin\StudentManager;
use App\Livewire\Admin\UserManager;
use App\Livewire\Auth\ForceResetPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Instructor\AssignmentManager;
use App\Livewire\Instructor\CourseList;
use App\Livewire\Student\AssignmentList;
use App\Livewire\Student\BrowseCourses;
use App\Livewire\Student\MyCourses;
use App\Livewire\Student\ViewMaterial;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isInstructor()) {
            return redirect()->route('instructor.dashboard');
        }

        return redirect()->route('student.dashboard');
    }

    return view('welcome');
})->name('home');

Route::get('/login', Login::class)->name('login')->middleware('guest');
Route::get('/register', Register::class)->name('register')->middleware('guest');

Route::get('/password/reset', ForceResetPassword::class)->name('password.force-reset')->middleware('auth');

Route::post('/logout', function () {
    auth()->logout();
    session()->invalidate();
    session()->regenerateToken();

    return redirect()->route('home');
})->name('logout')->middleware('auth');

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'role:administrator'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('admin.dashboard');
    Route::get('/users', UserManager::class)->name('admin.users');
    Route::get('/students', StudentManager::class)->name('admin.students');
    Route::get('/students/template', function () {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="students-template.csv"',
        ];

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['first_name', 'last_name', 'email', 'phone', 'student_number']);
            fputcsv($out, ['Jane', 'Doe', 'jane.doe@example.com', '+233200000000', '']);
            fputcsv($out, ['John', 'Smith', 'john.smith@example.com', '', 'STU-2026-001']);
            fclose($out);
        }, 'students-template.csv', $headers);
    })->name('admin.students.template');
    Route::get('/pathways', PathwayManager::class)->name('admin.pathways');
    Route::get('/courses', CourseManager::class)->name('admin.courses');
    Route::get('/enrollments', EnrollmentManager::class)->name('admin.enrollments');
    Route::get('/academics', AcademicManager::class)->name('admin.academics');
    Route::get('/materials', MaterialManager::class)->name('admin.materials');
    Route::get('/roles', RoleManager::class)->name('admin.roles');
    Route::get('/student-approvals', StudentApproval::class)->name('admin.student-approvals');
});

// Secure Material Viewer
Route::get('/materials/{material}/view/{filename?}', [MaterialViewController::class, 'show'])
    ->name('materials.view')
    ->middleware('auth');
Route::get('/materials/{material}/preview', [MaterialViewController::class, 'preview'])
    ->name('materials.preview')
    ->middleware('auth');

// Instructor Routes
Route::prefix('instructor')->middleware(['auth', 'role:instructor'])->group(function () {
    Route::get('/dashboard', App\Livewire\Instructor\Dashboard::class)->name('instructor.dashboard');
    Route::get('/courses', CourseList::class)->name('instructor.courses');
    Route::get('/assignments', AssignmentManager::class)->name('instructor.assignments');
});

// Student Routes
Route::prefix('student')->middleware(['auth', 'role:student'])->group(function () {
    Route::get('/dashboard', App\Livewire\Student\Dashboard::class)->name('student.dashboard');
    Route::get('/courses', BrowseCourses::class)->name('student.courses');
    Route::get('/my-courses', MyCourses::class)->name('student.my-courses');
    Route::get('/materials/{material}', ViewMaterial::class)->name('student.materials.show');
    Route::get('/assignments', AssignmentList::class)->name('student.assignments');
});
