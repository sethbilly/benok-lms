<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class BrowseCourses extends Component
{
    public string $search = '';

    public int $perPage = 10;

    public function updatedSearch(): void
    {
        $this->perPage = 10;
    }

    public function loadMore(): void
    {
        $this->perPage += 10;
    }

    public function enroll(int $courseId): void
    {
        $user = Auth::user();
        $course = Course::query()->findOrFail($courseId);

        $existing = Enrollment::query()
            ->where('user_id', $user->id)
            ->where('course_id', $courseId)
            ->first();

        if ($existing) {
            session()->flash('error', 'You have already applied for this course.');

            return;
        }

        $status = $course->requires_approval ? 'pending' : 'approved';

        Enrollment::query()->create([
            'user_id' => $user->id,
            'course_id' => $courseId,
            'status' => $status,
            'approved_at' => $status === 'approved' ? now() : null,
        ]);

        session()->flash('success', $course->requires_approval
            ? 'Enrollment request submitted. Awaiting admin approval.'
            : 'You have been enrolled successfully.');
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        $user = Auth::user();
        $enrolledCourseIds = Enrollment::query()->where('user_id', $user->id)->pluck('course_id');

        $query = Course::query()
            ->where('is_published', true)
            ->with(['instructors', 'semester.academicYear', 'studentLevel', 'pathway'])
            ->withCount(['enrollments' => fn ($q) => $q->where('status', 'approved'), 'modules', 'materials'])
            ->when($this->search, fn ($q) => $q->where(fn ($sub) => $sub->where('title', 'like', "%{$this->search}%")->orWhere('code', 'like', "%{$this->search}%")))
            ->latest();

        $totalCount = $query->count();
        $courses = $query->limit($this->perPage)->get();
        $hasMore = $totalCount > $this->perPage;

        return view('livewire.student.browse-courses', [
            'courses' => $courses,
            'enrolledCourseIds' => $enrolledCourseIds,
            'hasMore' => $hasMore,
            'totalCount' => $totalCount,
        ]);
    }
}
