<?php

namespace App\Livewire\Admin;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public function render(): \Illuminate\Contracts\View\View
    {
        return view('livewire.admin.dashboard', [
            'totalUsers' => User::query()->count(),
            'totalStudents' => User::query()->whereHas('roles', fn ($q) => $q->where('slug', 'student'))->count(),
            'totalInstructors' => User::query()->whereHas('roles', fn ($q) => $q->where('slug', 'instructor'))->count(),
            'totalCourses' => Course::query()->count(),
            'publishedCourses' => Course::query()->where('is_published', true)->count(),
            'pendingEnrollments' => Enrollment::query()->where('status', 'pending')->count(),
            'approvedEnrollments' => Enrollment::query()->where('status', 'approved')->count(),
            'totalAssignments' => Assignment::query()->count(),
            'recentEnrollments' => Enrollment::query()->with(['student', 'course'])->latest()->limit(5)->get(),
            'recentUsers' => User::query()->with('roles')->latest()->limit(5)->get(),
        ]);
    }
}
