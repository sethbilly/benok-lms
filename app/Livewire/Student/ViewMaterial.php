<?php

namespace App\Livewire\Student;

use App\Models\CourseMaterial;
use App\Models\Enrollment;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ViewMaterial extends Component
{
    public CourseMaterial $material;

    public function mount(CourseMaterial $material): void
    {
        $user = Auth::user();

        $isEnrolled = Enrollment::query()
            ->where('user_id', $user->id)
            ->where('course_id', $material->course_id)
            ->where('status', 'approved')
            ->exists();

        $isInstructor = $material->course->instructors()->where('users.id', $user->id)->exists();
        $isAdmin = $user->isAdmin();

        if (! $isEnrolled && ! $isInstructor && ! $isAdmin) {
            abort(403, 'You do not have access to this material.');
        }

        $this->material = $material->load('course');
    }

    public function render(): View
    {
        return view('livewire.student.view-material');
    }
}
