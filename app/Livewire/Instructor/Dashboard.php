<?php

namespace App\Livewire\Instructor;

use App\Models\Assignment;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public function render(): \Illuminate\Contracts\View\View
    {
        $user = Auth::user();
        $courseIds = $user->instructedCourses()->pluck('courses.id');

        return view('livewire.instructor.dashboard', [
            'courses' => $user->instructedCourses()->withCount(['enrollments' => fn ($q) => $q->where('status', 'approved'), 'modules', 'assignments'])->get(),
            'totalStudents' => Enrollment::query()->whereIn('course_id', $courseIds)->where('status', 'approved')->distinct('user_id')->count('user_id'),
            'totalAssignments' => Assignment::query()->whereIn('course_id', $courseIds)->count(),
            'pendingSubmissions' => \App\Models\AssignmentSubmission::query()->whereHas('assignment', fn ($q) => $q->whereIn('course_id', $courseIds))->whereNull('graded_at')->count(),
            'recentSubmissions' => \App\Models\AssignmentSubmission::query()
                ->whereHas('assignment', fn ($q) => $q->whereIn('course_id', $courseIds))
                ->with(['student', 'assignment.course'])
                ->latest('submitted_at')
                ->limit(5)
                ->get(),
        ]);
    }
}
