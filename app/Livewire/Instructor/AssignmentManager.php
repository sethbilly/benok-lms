<?php

namespace App\Livewire\Instructor;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class AssignmentManager extends Component
{
    use WithFileUploads, WithPagination;

    public bool $showModal = false;

    public bool $showGradeModal = false;

    public ?int $editingId = null;

    public ?int $courseFilter = null;

    public string $title = '';

    public string $description = '';

    public ?int $course_id = null;

    public string $type = 'assignment';

    public int $total_marks = 100;

    public string $due_date = '';

    public bool $is_published = false;

    public $attachment;

    public ?int $gradingSubmissionId = null;

    public ?int $gradingMarks = null;

    public string $gradingFeedback = '';

    public function openModal(?int $id = null): void
    {
        $this->resetForm();
        if ($id) {
            $assignment = Assignment::query()->findOrFail($id);
            $this->editingId = $id;
            $this->title = $assignment->title;
            $this->description = $assignment->description ?? '';
            $this->course_id = $assignment->course_id;
            $this->type = $assignment->type;
            $this->total_marks = $assignment->total_marks;
            $this->due_date = $assignment->due_date?->format('Y-m-d\TH:i') ?? '';
            $this->is_published = $assignment->is_published;
        }
        $this->showModal = true;
    }

    public function saveAssignment(): void
    {
        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'course_id' => ['required', 'exists:courses,id'],
            'total_marks' => ['required', 'integer', 'min:1'],
        ]);

        $data = [
            'title' => $this->title,
            'course_id' => $this->course_id,
            'description' => $this->description ?: null,
            'type' => $this->type,
            'total_marks' => $this->total_marks,
            'due_date' => $this->due_date ?: null,
            'is_published' => $this->is_published,
            'created_by' => Auth::id(),
        ];

        if ($this->attachment) {
            $data['attachment'] = $this->attachment->store('assignments', 'public');
        }

        if ($this->editingId) {
            Assignment::query()->findOrFail($this->editingId)->update($data);
        } else {
            Assignment::query()->create($data);
        }

        $this->showModal = false;
        $this->resetForm();
        session()->flash('success', 'Assignment saved.');
    }

    public function deleteAssignment(int $id): void
    {
        Assignment::query()->findOrFail($id)->delete();
        session()->flash('success', 'Assignment deleted.');
    }

    public function togglePublish(int $id): void
    {
        $assignment = Assignment::query()->findOrFail($id);
        $assignment->update(['is_published' => ! $assignment->is_published]);
    }

    public function openGradeModal(int $submissionId): void
    {
        $submission = AssignmentSubmission::query()->findOrFail($submissionId);
        $this->gradingSubmissionId = $submissionId;
        $this->gradingMarks = $submission->marks;
        $this->gradingFeedback = $submission->feedback ?? '';
        $this->showGradeModal = true;
    }

    public function saveGrade(): void
    {
        $this->validate([
            'gradingMarks' => ['required', 'integer', 'min:0'],
        ]);

        $submission = AssignmentSubmission::query()->findOrFail($this->gradingSubmissionId);
        $submission->update([
            'marks' => $this->gradingMarks,
            'feedback' => $this->gradingFeedback ?: null,
            'graded_by' => Auth::id(),
            'graded_at' => now(),
        ]);

        $this->showGradeModal = false;
        $this->gradingSubmissionId = null;
        session()->flash('success', 'Submission graded.');
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->title = '';
        $this->description = '';
        $this->course_id = null;
        $this->type = 'assignment';
        $this->total_marks = 100;
        $this->due_date = '';
        $this->is_published = false;
        $this->attachment = null;
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        $user = Auth::user();
        $courseIds = $user->instructedCourses()->pluck('courses.id');

        $assignments = Assignment::query()
            ->with(['course', 'submissions.student'])
            ->withCount('submissions')
            ->whereIn('course_id', $courseIds)
            ->when($this->courseFilter, fn ($q) => $q->where('course_id', $this->courseFilter))
            ->latest()
            ->paginate(15);

        return view('livewire.instructor.assignment-manager', [
            'assignments' => $assignments,
            'courses' => $user->instructedCourses,
        ]);
    }
}
