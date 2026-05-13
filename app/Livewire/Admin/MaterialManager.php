<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\CourseModule;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class MaterialManager extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';

    public ?int $courseFilter = null;

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $title = '';

    public string $description = '';

    public ?int $course_id = null;

    public ?int $course_module_id = null;

    public bool $is_downloadable = false;

    public $files = [];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openModal(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function saveMaterial(): void
    {
        if (! is_array($this->files)) {
            $this->files = $this->files ? [$this->files] : [];
        }

        $rules = [
            'course_id' => ['required', 'exists:courses,id'],
        ];

        if ($this->editingId) {
            $rules['title'] = ['required', 'string', 'max:255'];
            $rules['files.*'] = ['file', 'max:102400'];
        } else {
            $rules['files'] = ['required', 'array', 'min:1'];
            $rules['files.*'] = ['file', 'max:102400'];
        }

        $this->validate($rules);

        if ($this->editingId) {
            $data = [
                'title' => $this->title,
                'course_id' => $this->course_id,
                'course_module_id' => $this->course_module_id ?: null,
                'description' => $this->description ?: null,
                'is_downloadable' => $this->is_downloadable,
            ];

            if (! empty($this->files)) {
                $file = $this->files[0];
                $data['file_name'] = $file->getClientOriginalName();
                $data['file_type'] = $file->getMimeType();
                $data['file_size'] = $file->getSize();
                $data['file_path'] = $file->store('materials', 'local');
            }

            CourseMaterial::query()->findOrFail($this->editingId)->update($data);
        } else {
            foreach ($this->files as $file) {
                $fileName = $file->getClientOriginalName();
                $fileType = $file->getMimeType();
                $fileSize = $file->getSize();
                $path = $file->store('materials', 'local');

                $title = count($this->files) === 1 && $this->title
                    ? $this->title
                    : ($this->title ?: pathinfo($fileName, PATHINFO_FILENAME));

                CourseMaterial::query()->create([
                    'course_id' => $this->course_id,
                    'course_module_id' => $this->course_module_id ?: null,
                    'uploaded_by' => Auth::id(),
                    'title' => $title,
                    'description' => $this->description ?: null,
                    'file_path' => $path,
                    'file_name' => $fileName,
                    'file_type' => $fileType,
                    'file_size' => $fileSize,
                    'is_downloadable' => $this->is_downloadable,
                ]);
            }
        }

        $count = count($this->files) ?: 1;
        $this->showModal = false;
        $this->resetForm();
        session()->flash('success', $count.' material(s) saved successfully.');
    }

    public function deleteMaterial(int $id): void
    {
        $material = CourseMaterial::query()->findOrFail($id);
        Storage::disk('local')->delete($material->file_path);

        if ($material->preview_path) {
            Storage::disk('local')->delete($material->preview_path);
        }

        $material->delete();
        session()->flash('success', 'Material deleted.');
    }

    public function toggleDownloadable(int $id): void
    {
        $material = CourseMaterial::query()->findOrFail($id);
        $material->update(['is_downloadable' => ! $material->is_downloadable]);
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->title = '';
        $this->description = '';
        $this->course_id = null;
        $this->course_module_id = null;
        $this->is_downloadable = false;
        $this->files = [];
    }

    public function render(): View
    {
        return view('livewire.admin.material-manager', [
            'materials' => CourseMaterial::query()
                ->with(['course', 'module', 'uploader'])
                ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
                ->when($this->courseFilter, fn ($q) => $q->where('course_id', $this->courseFilter))
                ->latest()
                ->paginate(20),
            'courses' => Course::query()->orderBy('title')->get(),
            'modules' => $this->course_id ? CourseModule::query()->where('course_id', $this->course_id)->orderBy('sort_order')->get() : collect(),
        ]);
    }
}
