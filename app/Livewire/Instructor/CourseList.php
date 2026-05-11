<?php

namespace App\Livewire\Instructor;

use App\Models\CourseMaterial;
use App\Models\CourseModule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class CourseList extends Component
{
    use WithFileUploads;

    public ?int $selectedCourseId = null;

    public bool $showMaterialModal = false;

    public bool $showModuleModal = false;

    public string $materialTitle = '';

    public string $materialDescription = '';

    public ?int $materialModuleId = null;

    public bool $materialIsDownloadable = false;

    public $materialFiles = [];

    public string $moduleTitle = '';

    public string $moduleDescription = '';

    public ?int $editingModuleId = null;

    public function selectCourse(int $id): void
    {
        $this->selectedCourseId = $id;
    }

    public function openMaterialModal(): void
    {
        $this->resetMaterialForm();
        $this->showMaterialModal = true;
    }

    public function saveMaterial(): void
    {
        if (! is_array($this->materialFiles)) {
            $this->materialFiles = $this->materialFiles ? [$this->materialFiles] : [];
        }

        $this->validate([
            'materialFiles' => ['required', 'array', 'min:1'],
            'materialFiles.*' => ['file', 'max:102400'],
        ]);

        foreach ($this->materialFiles as $file) {
            $fileName = $file->getClientOriginalName();
            $fileType = $file->getMimeType();
            $fileSize = $file->getSize();
            $path = $file->store('materials', 'local');

            $title = count($this->materialFiles) === 1 && $this->materialTitle
                ? $this->materialTitle
                : ($this->materialTitle ?: pathinfo($fileName, PATHINFO_FILENAME));

            CourseMaterial::query()->create([
                'course_id' => $this->selectedCourseId,
                'course_module_id' => $this->materialModuleId ?: null,
                'uploaded_by' => Auth::id(),
                'title' => $title,
                'description' => $this->materialDescription ?: null,
                'file_path' => $path,
                'file_name' => $fileName,
                'file_type' => $fileType,
                'file_size' => $fileSize,
                'is_downloadable' => $this->materialIsDownloadable,
            ]);
        }

        $count = count($this->materialFiles);
        $this->showMaterialModal = false;
        $this->resetMaterialForm();
        session()->flash('success', $count . ' material(s) uploaded successfully.');
    }

    public function deleteMaterial(int $id): void
    {
        $material = CourseMaterial::query()->findOrFail($id);
        Storage::disk('local')->delete($material->file_path);

        if ($material->preview_path) {
            Storage::disk('local')->delete($material->preview_path);
        }

        $material->delete();
    }

    public function openModuleModal(?int $id = null): void
    {
        $this->resetModuleForm();
        if ($id) {
            $module = CourseModule::query()->findOrFail($id);
            $this->editingModuleId = $id;
            $this->moduleTitle = $module->title;
            $this->moduleDescription = $module->description ?? '';
        }
        $this->showModuleModal = true;
    }

    public function saveModule(): void
    {
        $this->validate([
            'moduleTitle' => ['required', 'string', 'max:255'],
        ]);

        $data = [
            'course_id' => $this->selectedCourseId,
            'title' => $this->moduleTitle,
            'description' => $this->moduleDescription ?: null,
            'is_published' => true,
        ];

        if ($this->editingModuleId) {
            CourseModule::query()->findOrFail($this->editingModuleId)->update($data);
        } else {
            $maxOrder = CourseModule::query()->where('course_id', $this->selectedCourseId)->max('sort_order') ?? 0;
            $data['sort_order'] = $maxOrder + 1;
            CourseModule::query()->create($data);
        }

        $this->showModuleModal = false;
        $this->resetModuleForm();
    }

    public function deleteModule(int $id): void
    {
        CourseModule::query()->findOrFail($id)->delete();
    }

    public function resetMaterialForm(): void
    {
        $this->materialTitle = '';
        $this->materialDescription = '';
        $this->materialModuleId = null;
        $this->materialIsDownloadable = false;
        $this->materialFiles = [];
    }

    public function resetModuleForm(): void
    {
        $this->editingModuleId = null;
        $this->moduleTitle = '';
        $this->moduleDescription = '';
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        $user = Auth::user();
        $courses = $user->instructedCourses()->with(['modules.materials', 'materials'])->withCount(['enrollments' => fn ($q) => $q->where('status', 'approved')])->get();

        $selectedCourse = $this->selectedCourseId ? $courses->firstWhere('id', $this->selectedCourseId) : null;
        $modules = $selectedCourse ? $selectedCourse->modules : collect();

        return view('livewire.instructor.course-list', [
            'courses' => $courses,
            'selectedCourse' => $selectedCourse,
            'modules' => $modules,
        ]);
    }
}
