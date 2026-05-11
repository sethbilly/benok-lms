<?php

namespace App\Livewire\Student;

use App\Models\AssignmentSubmission;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public function render(): \Illuminate\Contracts\View\View
    {
        $user = Auth::user();

        $enrollments = Enrollment::query()
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->with('course')
            ->get();

        $courseIds = $enrollments->pluck('course_id');

        return view('livewire.student.dashboard', [
            'enrolledCourses' => $enrollments->count(),
            'pendingEnrollments' => Enrollment::query()->where('user_id', $user->id)->where('status', 'pending')->count(),
            'completedCourses' => $enrollments->whereNotNull('completed_at')->count(),
            'totalSubmissions' => AssignmentSubmission::query()->where('user_id', $user->id)->count(),
            'pendingAssignments' => \App\Models\Assignment::query()
                ->whereIn('course_id', $courseIds)
                ->where('is_published', true)
                ->whereDoesntHave('submissions', fn ($q) => $q->where('user_id', $user->id))
                ->count(),
            'recentEnrollments' => $enrollments->take(5),
            'recentSubmissions' => AssignmentSubmission::query()
                ->where('user_id', $user->id)
                ->with(['assignment.course'])
                ->latest('submitted_at')
                ->limit(5)
                ->get(),
        ]);
    }
}
