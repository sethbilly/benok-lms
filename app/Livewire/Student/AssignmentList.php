<?php

namespace App\Livewire\Student;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class AssignmentList extends Component
{
    use WithFileUploads, WithPagination;

    public bool $showSubmitModal = false;

    public ?int $submittingAssignmentId = null;

    public string $submissionContent = '';

    public $submissionFile;

    public function openSubmitModal(int $assignmentId): void
    {
        $this->submittingAssignmentId = $assignmentId;
        $this->submissionContent = '';
        $this->submissionFile = null;
        $this->showSubmitModal = true;
    }

    public function submitAssignment(): void
    {
        $this->validate([
            'submissionContent' => ['nullable', 'string'],
        ]);

        $data = [
            'assignment_id' => $this->submittingAssignmentId,
            'user_id' => Auth::id(),
            'content' => $this->submissionContent ?: null,
            'submitted_at' => now(),
        ];

        if ($this->submissionFile) {
            $path = $this->submissionFile->store('submissions', 'public');
            $data['file_path'] = $path;
            $data['file_name'] = $this->submissionFile->getClientOriginalName();
        }

        AssignmentSubmission::query()->updateOrCreate(
            ['assignment_id' => $this->submittingAssignmentId, 'user_id' => Auth::id()],
            $data
        );

        $this->showSubmitModal = false;
        session()->flash('success', 'Assignment submitted successfully.');
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        $user = Auth::user();
        $courseIds = Enrollment::query()->where('user_id', $user->id)->where('status', 'approved')->pluck('course_id');

        $assignments = Assignment::query()
            ->whereIn('course_id', $courseIds)
            ->where('is_published', true)
            ->with(['course', 'submissions' => fn ($q) => $q->where('user_id', $user->id)])
            ->latest('due_date')
            ->paginate(15);

        return view('livewire.student.assignment-list', [
            'assignments' => $assignments,
        ]);
    }
}
