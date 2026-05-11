<?php

namespace App\Livewire\Admin;

use App\Models\Pathway;
use Livewire\Component;
use Livewire\WithPagination;

class PathwayManager extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $description = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openModal(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function editPathway(int $id): void
    {
        $pathway = Pathway::query()->findOrFail($id);
        $this->editingId = $id;
        $this->name = $pathway->name;
        $this->description = $pathway->description ?? '';
        $this->showModal = true;
    }

    public function savePathway(): void
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
        ];

        if (! $this->editingId) {
            $rules['name'][] = 'unique:pathways';
        } else {
            $rules['name'][] = 'unique:pathways,name,' . $this->editingId;
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'description' => $this->description ?: null,
        ];

        if ($this->editingId) {
            Pathway::query()->findOrFail($this->editingId)->update($data);
        } else {
            Pathway::query()->create($data);
        }

        $this->showModal = false;
        $this->resetForm();
        session()->flash('success', $this->editingId ? 'Pathway updated.' : 'Pathway created.');
    }

    public function deletePathway(int $id): void
    {
        $pathway = Pathway::query()->findOrFail($id);

        if ($pathway->hasEnrolledStudents()) {
            session()->flash('error', 'Cannot delete this pathway — it contains courses with enrolled students.');

            return;
        }

        $pathway->delete();
        session()->flash('success', 'Pathway deleted.');
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->description = '';
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('livewire.admin.pathway-manager', [
            'pathways' => Pathway::query()
                ->withCount(['courses', 'enrollments as enrolled_students_count' => fn ($q) => $q->where('enrollments.status', 'approved')])
                ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
                ->latest()
                ->paginate(15),
        ]);
    }
}
