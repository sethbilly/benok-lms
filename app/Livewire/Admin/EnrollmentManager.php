<?php

namespace App\Livewire\Admin;

use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class EnrollmentManager extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    /** @var array<int> */
    public array $selected = [];

    public bool $selectAll = false;

    public function updatingSearch(): void
    {
        $this->resetPage();
        $this->resetSelection();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
        $this->resetSelection();
    }

    public function updatedSelectAll(bool $value): void
    {
        if ($value) {
            $this->selected = $this->getPendingEnrollmentIds();
        } else {
            $this->selected = [];
        }
    }

    public function updatedSelected(): void
    {
        $pendingIds = $this->getPendingEnrollmentIds();
        $this->selectAll = ! empty($pendingIds) && empty(array_diff($pendingIds, $this->selected));
    }

    public function approve(int $id): void
    {
        $enrollment = Enrollment::query()->findOrFail($id);
        $enrollment->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);
        $this->removeFromSelection($id);
        session()->flash('success', 'Enrollment approved.');
    }

    public function reject(int $id): void
    {
        $enrollment = Enrollment::query()->findOrFail($id);
        $enrollment->update(['status' => 'rejected']);
        $this->removeFromSelection($id);
        session()->flash('success', 'Enrollment rejected.');
    }

    public function bulkApprove(): void
    {
        if (empty($this->selected)) {
            return;
        }

        $count = Enrollment::query()
            ->whereIn('id', $this->selected)
            ->where('status', 'pending')
            ->update([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => Auth::id(),
            ]);

        $this->resetSelection();
        session()->flash('success', "{$count} enrollment(s) approved.");
    }

    public function bulkReject(): void
    {
        if (empty($this->selected)) {
            return;
        }

        $count = Enrollment::query()
            ->whereIn('id', $this->selected)
            ->where('status', 'pending')
            ->update(['status' => 'rejected']);

        $this->resetSelection();
        session()->flash('success', "{$count} enrollment(s) rejected.");
    }

    private function resetSelection(): void
    {
        $this->selected = [];
        $this->selectAll = false;
    }

    private function removeFromSelection(int $id): void
    {
        $this->selected = array_values(array_diff($this->selected, [$id]));
        $this->selectAll = false;
    }

    /**
     * @return array<int>
     */
    private function getPendingEnrollmentIds(): array
    {
        return Enrollment::query()
            ->where('status', 'pending')
            ->when($this->search, fn ($q) => $q->whereHas('student', fn ($s) => $s->where('first_name', 'like', "%{$this->search}%")->orWhere('last_name', 'like', "%{$this->search}%")->orWhere('student_number', 'like', "%{$this->search}%"))
                ->orWhereHas('course', fn ($c) => $c->where('title', 'like', "%{$this->search}%")))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->pluck('id')
            ->toArray();
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('livewire.admin.enrollment-manager', [
            'enrollments' => Enrollment::query()
                ->with(['student', 'course', 'approver'])
                ->when($this->search, fn ($q) => $q->whereHas('student', fn ($s) => $s->where('first_name', 'like', "%{$this->search}%")->orWhere('last_name', 'like', "%{$this->search}%")->orWhere('student_number', 'like', "%{$this->search}%"))
                    ->orWhereHas('course', fn ($c) => $c->where('title', 'like', "%{$this->search}%")))
                ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
                ->latest()
                ->paginate(20),
        ]);
    }
}
