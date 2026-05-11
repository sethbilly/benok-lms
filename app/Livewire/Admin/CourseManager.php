<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Models\Pathway;
use App\Models\Semester;
use App\Models\StudentLevel;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class CourseManager extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $title = '';

    public string $code = '';

    public string $description = '';

    public ?int $semester_id = null;

    public ?int $student_level_id = null;

    public int $credit_hours = 3;

    public bool $is_published = false;

    public ?int $pathway_id = null;

    public bool $requires_approval = true;

    /** @var array<int> */
    public array $selectedInstructors = [];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openModal(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function editCourse(int $id): void
    {
        $course = Course::query()->with('instructors')->findOrFail($id);
        $this->editingId = $id;
        $this->title = $course->title;
        $this->code = $course->code;
        $this->description = $course->description ?? '';
        $this->pathway_id = $course->pathway_id;
        $this->semester_id = $course->semester_id;
        $this->student_level_id = $course->student_level_id;
        $this->credit_hours = $course->credit_hours;
        $this->is_published = $course->is_published;
        $this->requires_approval = $course->requires_approval;
        $this->selectedInstructors = $course->instructors->pluck('id')->toArray();
        $this->showModal = true;
    }

    public function saveCourse(): void
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20'],
            'credit_hours' => ['required', 'integer', 'min:1'],
        ];

        if (! $this->editingId) {
            $rules['code'][] = 'unique:courses';
        } else {
            $rules['code'][] = 'unique:courses,code,' . $this->editingId;
        }

        $this->validate($rules);

        $data = [
            'title' => $this->title,
            'code' => strtoupper($this->code),
            'description' => $this->description ?: null,
            'pathway_id' => $this->pathway_id ?: null,
            'semester_id' => $this->semester_id ?: null,
            'student_level_id' => $this->student_level_id ?: null,
            'credit_hours' => $this->credit_hours,
            'is_published' => $this->is_published,
            'requires_approval' => $this->requires_approval,
        ];

        if ($this->editingId) {
            $course = Course::query()->findOrFail($this->editingId);
            $course->update($data);
        } else {
            $course = Course::query()->create($data);
        }

        $course->instructors()->sync($this->selectedInstructors);

        $this->showModal = false;
        $this->resetForm();
        session()->flash('success', $this->editingId ? 'Course updated.' : 'Course created.');
    }

    public function togglePublish(int $id): void
    {
        $course = Course::query()->findOrFail($id);
        $course->update(['is_published' => ! $course->is_published]);
    }

    public function deleteCourse(int $id): void
    {
        Course::query()->findOrFail($id)->delete();
        session()->flash('success', 'Course deleted.');
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->title = '';
        $this->code = '';
        $this->description = '';
        $this->pathway_id = null;
        $this->semester_id = null;
        $this->student_level_id = null;
        $this->credit_hours = 3;
        $this->is_published = false;
        $this->requires_approval = true;
        $this->selectedInstructors = [];
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('livewire.admin.course-manager', [
            'courses' => Course::query()
                ->with(['pathway', 'semester.academicYear', 'studentLevel', 'instructors'])
                ->withCount(['enrollments', 'modules', 'materials'])
                ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%")->orWhere('code', 'like', "%{$this->search}%"))
                ->latest()
                ->paginate(15),
            'semesters' => Semester::query()->with('academicYear')->get(),
            'levels' => StudentLevel::query()->orderBy('sort_order')->get(),
            'pathways' => Pathway::query()->orderBy('name')->get(),
            'instructors' => User::query()->whereHas('roles', fn ($q) => $q->where('slug', 'instructor'))->get(),
        ]);
    }
}
