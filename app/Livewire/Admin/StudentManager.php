<?php

namespace App\Livewire\Admin;

use App\Models\Role;
use App\Models\User;
use App\Services\MailService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use PhpOffice\PhpSpreadsheet\IOFactory;

class StudentManager extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';

    public string $statusFilter = 'all';

    public bool $showCreateModal = false;

    public bool $showBulkModal = false;

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone = '';

    public string $student_number = '';

    public ?int $editingStudentId = null;

    public $bulkFile;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
        $this->resetForm();
    }

    public function editStudent(int $studentId): void
    {
        $student = User::query()->findOrFail($studentId);
        $this->editingStudentId = $studentId;
        $this->first_name = $student->first_name;
        $this->last_name = $student->last_name;
        $this->email = $student->email;
        $this->phone = $student->phone ?? '';
        $this->student_number = $student->student_number ?? '';
        $this->showCreateModal = true;
    }

    public function saveStudent(): void
    {
        $rules = [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'student_number' => ['nullable', 'string', 'max:32'],
        ];

        if (! $this->editingStudentId) {
            $rules['email'][] = 'unique:users,email';
        } else {
            $rules['email'][] = 'unique:users,email,'.$this->editingStudentId;
        }

        $this->validate($rules);

        $mailer = app(MailService::class);

        if ($this->editingStudentId) {
            $student = User::query()->findOrFail($this->editingStudentId);
            $student->update([
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'phone' => $this->phone ?: null,
                'student_number' => $this->student_number ?: null,
            ]);

            $this->ensureStudentRole($student);

            session()->flash('success', 'Student updated successfully.');
        } else {
            $password = $this->generateDefaultPassword();

            $student = User::query()->create([
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'phone' => $this->phone ?: null,
                'student_number' => $this->student_number ?: null,
                'password' => bcrypt($password),
                'is_active' => true,
                'registration_status' => 'approved',
                'must_reset_password' => true,
            ]);

            $this->ensureStudentRole($student);

            if (empty($student->student_number)) {
                $student->update([
                    'student_number' => 'STU-'.date('Y').'-'.str_pad((string) $student->id, 3, '0', STR_PAD_LEFT),
                ]);
            }

            $mailer->sendDefaultPassword($student->email, $student->name, $password, route('login'));

            session()->flash('success', 'Student created and credentials emailed.');
        }

        $this->showCreateModal = false;
        $this->resetForm();
    }

    public function toggleActive(int $studentId): void
    {
        $student = User::query()->findOrFail($studentId);
        $student->update(['is_active' => ! $student->is_active]);
    }

    public function openBulkModal(): void
    {
        $this->bulkFile = null;
        $this->showBulkModal = true;
    }

    public function closeBulkModal(): void
    {
        $this->showBulkModal = false;
        $this->bulkFile = null;
    }

    public function uploadBulk(): void
    {
        $this->validate([
            'bulkFile' => ['required', 'file', 'mimes:csv,txt,xlsx,xls', 'max:5120'],
        ]);

        $rows = $this->parseSpreadsheet($this->bulkFile->getRealPath(), $this->bulkFile->getClientOriginalExtension());

        if (count($rows) === 0) {
            session()->flash('error', 'The uploaded file is empty or unreadable.');

            return;
        }

        $header = array_map(fn ($h) => Str::snake(strtolower(trim((string) $h))), array_shift($rows));

        $required = ['first_name', 'last_name', 'email'];
        if (count(array_intersect($required, $header)) !== count($required)) {
            session()->flash('error', 'CSV/Excel must include columns: first_name, last_name, email (phone, student_number optional).');

            return;
        }

        $mailer = app(MailService::class);
        $loginUrl = route('login');
        $studentRole = Role::query()->where('slug', 'student')->first();

        $created = 0;
        $skipped = 0;
        $emailed = 0;

        foreach ($rows as $row) {
            $row = array_pad(array_slice($row, 0, count($header)), count($header), null);
            $data = array_combine($header, array_map(fn ($v) => is_string($v) ? trim($v) : $v, $row));

            $email = (string) ($data['email'] ?? '');
            $firstName = (string) ($data['first_name'] ?? '');
            $lastName = (string) ($data['last_name'] ?? '');

            if ($email === '' || $firstName === '' || $lastName === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped++;

                continue;
            }

            if (User::query()->where('email', $email)->exists()) {
                $skipped++;

                continue;
            }

            $password = $this->generateDefaultPassword();

            $student = User::query()->create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'phone' => ! empty($data['phone']) ? (string) $data['phone'] : null,
                'student_number' => ! empty($data['student_number']) ? (string) $data['student_number'] : null,
                'password' => bcrypt($password),
                'is_active' => true,
                'registration_status' => 'approved',
                'must_reset_password' => true,
            ]);

            if ($studentRole) {
                $student->roles()->syncWithoutDetaching([$studentRole->id]);
            }

            if (empty($student->student_number)) {
                $student->update([
                    'student_number' => 'STU-'.date('Y').'-'.str_pad((string) $student->id, 3, '0', STR_PAD_LEFT),
                ]);
            }

            if ($mailer->sendDefaultPassword($student->email, $student->name, $password, $loginUrl)) {
                $emailed++;
            }

            $created++;
        }

        $this->showBulkModal = false;
        $this->bulkFile = null;

        session()->flash('success', "$created student(s) imported, $emailed credentials emailed, $skipped skipped.");
    }

    /**
     * @return array<int, array<int, mixed>>
     */
    private function parseSpreadsheet(string $path, string $extension): array
    {
        $extension = strtolower($extension);

        try {
            if (in_array($extension, ['csv', 'txt'], true)) {
                $rows = [];
                if (($handle = fopen($path, 'r')) !== false) {
                    while (($row = fgetcsv($handle)) !== false) {
                        $rows[] = $row;
                    }
                    fclose($handle);
                }

                return $rows;
            }

            $reader = IOFactory::createReaderForFile($path);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($path);

            return $spreadsheet->getActiveSheet()->toArray(null, true, true, false);
        } catch (\Throwable $e) {
            Log::error('Student bulk upload parse failed: '.$e->getMessage());

            return [];
        }
    }

    private function ensureStudentRole(User $student): void
    {
        $role = Role::query()->where('slug', 'student')->first();
        if ($role) {
            $student->roles()->syncWithoutDetaching([$role->id]);
        }
    }

    private function generateDefaultPassword(): string
    {
        return Str::upper(Str::random(3)).random_int(100, 999).Str::random(2);
    }

    public function resetForm(): void
    {
        $this->editingStudentId = null;
        $this->first_name = '';
        $this->last_name = '';
        $this->email = '';
        $this->phone = '';
        $this->student_number = '';
        $this->resetErrorBag();
    }

    public function render(): View
    {
        $students = User::query()
            ->whereHas('roles', fn ($q) => $q->where('slug', 'student'))
            ->with('roles')
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('first_name', 'like', "%{$this->search}%")
                    ->orWhere('last_name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%")
                    ->orWhere('student_number', 'like', "%{$this->search}%");
            }))
            ->when($this->statusFilter === 'active', fn ($q) => $q->where('is_active', true))
            ->when($this->statusFilter === 'inactive', fn ($q) => $q->where('is_active', false))
            ->latest()
            ->paginate(15);

        return view('livewire.admin.student-manager', [
            'students' => $students,
        ]);
    }
}
