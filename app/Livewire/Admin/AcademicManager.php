<?php

namespace App\Livewire\Admin;

use App\Models\AcademicYear;
use App\Models\Semester;
use App\Models\StudentLevel;
use Livewire\Component;

class AcademicManager extends Component
{
    public bool $showYearModal = false;

    public bool $showSemesterModal = false;

    public bool $showLevelModal = false;

    public ?int $editingYearId = null;

    public ?int $editingSemesterId = null;

    public ?int $editingLevelId = null;

    public string $yearName = '';

    public string $yearStart = '';

    public string $yearEnd = '';

    public bool $yearIsCurrent = false;

    public string $semesterName = '';

    public ?int $semesterYearId = null;

    public string $semesterStart = '';

    public string $semesterEnd = '';

    public bool $semesterIsCurrent = false;

    public string $levelName = '';

    public string $levelSlug = '';

    public int $levelSortOrder = 0;

    public function openYearModal(?int $id = null): void
    {
        $this->resetYearForm();
        if ($id) {
            $year = AcademicYear::query()->findOrFail($id);
            $this->editingYearId = $id;
            $this->yearName = $year->name;
            $this->yearStart = $year->start_date->format('Y-m-d');
            $this->yearEnd = $year->end_date->format('Y-m-d');
            $this->yearIsCurrent = $year->is_current;
        }
        $this->showYearModal = true;
    }

    public function saveYear(): void
    {
        $this->validate([
            'yearName' => ['required', 'string', 'max:255'],
            'yearStart' => ['required', 'date'],
            'yearEnd' => ['required', 'date', 'after:yearStart'],
        ]);

        if ($this->yearIsCurrent) {
            AcademicYear::query()->where('is_current', true)->update(['is_current' => false]);
        }

        $data = [
            'name' => $this->yearName,
            'start_date' => $this->yearStart,
            'end_date' => $this->yearEnd,
            'is_current' => $this->yearIsCurrent,
        ];

        if ($this->editingYearId) {
            AcademicYear::query()->findOrFail($this->editingYearId)->update($data);
        } else {
            AcademicYear::query()->create($data);
        }

        $this->showYearModal = false;
        $this->resetYearForm();
    }

    public function deleteYear(int $id): void
    {
        AcademicYear::query()->findOrFail($id)->delete();
    }

    public function openSemesterModal(?int $id = null): void
    {
        $this->resetSemesterForm();
        if ($id) {
            $semester = Semester::query()->findOrFail($id);
            $this->editingSemesterId = $id;
            $this->semesterName = $semester->name;
            $this->semesterYearId = $semester->academic_year_id;
            $this->semesterStart = $semester->start_date->format('Y-m-d');
            $this->semesterEnd = $semester->end_date->format('Y-m-d');
            $this->semesterIsCurrent = $semester->is_current;
        }
        $this->showSemesterModal = true;
    }

    public function saveSemester(): void
    {
        $this->validate([
            'semesterName' => ['required', 'string', 'max:255'],
            'semesterYearId' => ['required', 'exists:academic_years,id'],
            'semesterStart' => ['required', 'date'],
            'semesterEnd' => ['required', 'date', 'after:semesterStart'],
        ]);

        if ($this->semesterIsCurrent) {
            Semester::query()->where('is_current', true)->update(['is_current' => false]);
        }

        $data = [
            'name' => $this->semesterName,
            'academic_year_id' => $this->semesterYearId,
            'start_date' => $this->semesterStart,
            'end_date' => $this->semesterEnd,
            'is_current' => $this->semesterIsCurrent,
        ];

        if ($this->editingSemesterId) {
            Semester::query()->findOrFail($this->editingSemesterId)->update($data);
        } else {
            Semester::query()->create($data);
        }

        $this->showSemesterModal = false;
        $this->resetSemesterForm();
    }

    public function deleteSemester(int $id): void
    {
        Semester::query()->findOrFail($id)->delete();
    }

    public function openLevelModal(?int $id = null): void
    {
        $this->resetLevelForm();
        if ($id) {
            $level = StudentLevel::query()->findOrFail($id);
            $this->editingLevelId = $id;
            $this->levelName = $level->name;
            $this->levelSlug = $level->slug;
            $this->levelSortOrder = $level->sort_order;
        }
        $this->showLevelModal = true;
    }

    public function saveLevel(): void
    {
        $this->validate([
            'levelName' => ['required', 'string', 'max:255'],
            'levelSlug' => ['required', 'string', 'max:255'],
        ]);

        $data = [
            'name' => $this->levelName,
            'slug' => $this->levelSlug,
            'sort_order' => $this->levelSortOrder,
        ];

        if ($this->editingLevelId) {
            StudentLevel::query()->findOrFail($this->editingLevelId)->update($data);
        } else {
            StudentLevel::query()->create($data);
        }

        $this->showLevelModal = false;
        $this->resetLevelForm();
    }

    public function deleteLevel(int $id): void
    {
        StudentLevel::query()->findOrFail($id)->delete();
    }

    public function resetYearForm(): void
    {
        $this->editingYearId = null;
        $this->yearName = '';
        $this->yearStart = '';
        $this->yearEnd = '';
        $this->yearIsCurrent = false;
    }

    public function resetSemesterForm(): void
    {
        $this->editingSemesterId = null;
        $this->semesterName = '';
        $this->semesterYearId = null;
        $this->semesterStart = '';
        $this->semesterEnd = '';
        $this->semesterIsCurrent = false;
    }

    public function resetLevelForm(): void
    {
        $this->editingLevelId = null;
        $this->levelName = '';
        $this->levelSlug = '';
        $this->levelSortOrder = 0;
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('livewire.admin.academic-manager', [
            'academicYears' => AcademicYear::query()->with('semesters')->latest()->get(),
            'studentLevels' => StudentLevel::query()->orderBy('sort_order')->get(),
        ]);
    }
}
