<?php

namespace App\Livewire\Student;

use App\Models\Enrollment;
use App\Models\ModuleCompletion;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MyCourses extends Component
{
    public ?int $selectedCourseId = null;

    public function selectCourse(int $enrollmentId): void
    {
        $enrollment = Enrollment::query()->findOrFail($enrollmentId);
        $this->selectedCourseId = $enrollment->course_id;
    }

    public function completeModule(int $moduleId): void
    {
        $user = Auth::user();

        ModuleCompletion::query()->updateOrCreate(
            ['user_id' => $user->id, 'course_module_id' => $moduleId],
            ['completed_at' => now()]
        );

        $this->updateProgress();
    }

    public function uncompleteModule(int $moduleId): void
    {
        ModuleCompletion::query()
            ->where('user_id', Auth::id())
            ->where('course_module_id', $moduleId)
            ->delete();

        $this->updateProgress();
    }

    private function updateProgress(): void
    {
        if (! $this->selectedCourseId) {
            return;
        }

        $user = Auth::user();
        $enrollment = Enrollment::query()
            ->where('user_id', $user->id)
            ->where('course_id', $this->selectedCourseId)
            ->first();

        if (! $enrollment) {
            return;
        }

        $totalModules = \App\Models\CourseModule::query()->where('course_id', $this->selectedCourseId)->count();
        if ($totalModules === 0) {
            return;
        }

        $completedModules = ModuleCompletion::query()
            ->where('user_id', $user->id)
            ->whereHas('module', fn ($q) => $q->where('course_id', $this->selectedCourseId))
            ->count();

        $percentage = (int) round(($completedModules / $totalModules) * 100);
        $enrollment->update([
            'progress_percentage' => $percentage,
            'completed_at' => $percentage === 100 ? now() : null,
        ]);
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        $user = Auth::user();

        $enrollments = Enrollment::query()
            ->where('user_id', $user->id)
            ->with(['course.modules.materials', 'course.materials', 'course.instructors', 'course.pathway'])
            ->latest()
            ->get();

        if (! $this->selectedCourseId && $enrollments->isNotEmpty()) {
            $this->selectedCourseId = $enrollments->first()->course_id;
        }

        $selectedEnrollment = $this->selectedCourseId
            ? $enrollments->firstWhere('course_id', $this->selectedCourseId)
            : null;

        $completedModuleIds = $this->selectedCourseId
            ? ModuleCompletion::query()
                ->where('user_id', $user->id)
                ->whereHas('module', fn ($q) => $q->where('course_id', $this->selectedCourseId))
                ->pluck('course_module_id')
            : collect();

        return view('livewire.student.my-courses', [
            'enrollments' => $enrollments,
            'selectedEnrollment' => $selectedEnrollment,
            'completedModuleIds' => $completedModuleIds,
        ]);
    }
}