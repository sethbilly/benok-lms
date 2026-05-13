<?php

namespace App\Livewire\Admin;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\MailService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class UserManager extends Component
{
    use WithFileUploads, WithPagination;

    /**
     * Roles that may be created/managed via this screen.
     * Students are managed exclusively via the Student Management screen.
     *
     * @var list<string>
     */
    private const ALLOWED_ROLE_SLUGS = ['administrator', 'instructor'];

    public string $search = '';

    public string $roleFilter = '';

    public bool $showCreateModal = false;

    public bool $showBulkModal = false;

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone = '';

    public string $selectedRole = '';

    /**
     * Permission slugs currently selected in the modal.
     *
     * @var list<string>
     */
    public array $selectedPermissions = [];

    public $bulkFile;

    public ?int $editingUserId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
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

    public function editUser(int $userId): void
    {
        $user = User::query()->with('permissions:id,slug')->findOrFail($userId);
        $this->editingUserId = $userId;
        $this->first_name = $user->first_name;
        $this->last_name = $user->last_name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
        $this->selectedRole = $user->roles->first()?->slug ?? '';
        $this->selectedPermissions = $user->permissions->pluck('slug')->all();
        $this->showCreateModal = true;
    }

    public function saveUser(): void
    {
        $rules = [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'selectedRole' => ['required', 'string', 'in:'.implode(',', self::ALLOWED_ROLE_SLUGS)],
        ];

        if (! $this->editingUserId) {
            $rules['email'][] = 'unique:users,email';
            $rules['phone'] = ['required', 'string', 'max:32'];
        } else {
            $rules['email'][] = 'unique:users,email,'.$this->editingUserId;
        }

        $this->validate($rules);

        $mailer = app(MailService::class);

        if ($this->editingUserId) {
            $user = User::query()->findOrFail($this->editingUserId);
            $user->update([
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'phone' => $this->phone ?: null,
            ]);

            $role = Role::query()->where('slug', $this->selectedRole)->first();
            if ($role) {
                $user->roles()->sync([$role->id]);
            }

            $this->syncPermissions($user);

            session()->flash('success', 'User updated successfully.');
        } else {
            $password = $this->generateDefaultPassword();

            $user = User::query()->create([
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'phone' => $this->phone,
                'password' => bcrypt($password),
                'is_active' => true,
                'registration_status' => 'approved',
                'must_reset_password' => true,
            ]);

            $role = Role::query()->where('slug', $this->selectedRole)->first();
            if ($role) {
                $user->roles()->sync([$role->id]);
            }

            $this->syncPermissions($user);

            $smsSent = $mailer->sendDefaultPasswordSms($user->name, $password, $user->phone);
            $mailer->sendDefaultPassword($user->email, $user->name, $password, route('login'));

            session()->flash(
                'success',
                $smsSent
                    ? 'User created. Temporary password sent via SMS.'
                    : 'User created and emailed. SMS delivery failed — check the logs.'
            );
        }

        $this->showCreateModal = false;
        $this->resetForm();
    }

    public function toggleActive(int $userId): void
    {
        $user = User::query()->findOrFail($userId);
        $user->update(['is_active' => ! $user->is_active]);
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
        $this->validate(['bulkFile' => ['required', 'file', 'mimes:csv,txt', 'max:2048']]);

        $mailer = app(MailService::class);
        $loginUrl = route('login');

        $path = $this->bulkFile->getRealPath();
        $rows = array_map('str_getcsv', file($path));
        $header = array_map(fn ($h) => Str::snake(strtolower(trim((string) $h))), array_shift($rows));

        $required = ['first_name', 'last_name', 'email', 'phone', 'role'];
        if (count(array_intersect($required, $header)) !== count($required)) {
            session()->flash('error', 'CSV must include columns: first_name, last_name, email, phone, role.');

            return;
        }

        $created = 0;
        $emailed = 0;
        $smsed = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            $row = array_pad(array_slice($row, 0, count($header)), count($header), null);
            $data = array_combine($header, array_map(fn ($v) => is_string($v) ? trim($v) : $v, $row));

            $email = (string) ($data['email'] ?? '');
            $phone = (string) ($data['phone'] ?? '');
            $roleName = strtolower((string) ($data['role'] ?? ''));

            if ($email === '' || $phone === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped++;

                continue;
            }

            if (! in_array($roleName, self::ALLOWED_ROLE_SLUGS, true)) {
                $skipped++;

                continue;
            }

            if (User::query()->where('email', $email)->exists()) {
                $skipped++;

                continue;
            }

            $password = $this->generateDefaultPassword();

            $user = User::query()->create([
                'first_name' => $data['first_name'] ?? '',
                'last_name' => $data['last_name'] ?? '',
                'email' => $email,
                'phone' => $phone,
                'password' => bcrypt($password),
                'is_active' => true,
                'registration_status' => 'approved',
                'must_reset_password' => true,
            ]);

            $role = Role::query()->where('slug', $roleName)->first();
            if ($role) {
                $user->roles()->syncWithoutDetaching([$role->id]);
            }

            if ($mailer->sendDefaultPassword($user->email, $user->name, $password, $loginUrl)) {
                $emailed++;
            }
            if ($mailer->sendDefaultPasswordSms($user->name, $password, $user->phone)) {
                $smsed++;
            }

            $created++;
        }

        $this->showBulkModal = false;
        $this->bulkFile = null;
        session()->flash(
            'success',
            "$created users imported, $emailed emailed, $smsed SMS sent, $skipped skipped."
        );
    }

    private function generateDefaultPassword(): string
    {
        return Str::upper(Str::random(3)).random_int(100, 999).Str::random(2);
    }

    /**
     * Sync the selected permission slugs onto the user.
     */
    private function syncPermissions(User $user): void
    {
        $ids = Permission::query()
            ->whereIn('slug', $this->selectedPermissions)
            ->pluck('id')
            ->all();

        $user->permissions()->sync($ids);
    }

    public function resetForm(): void
    {
        $this->editingUserId = null;
        $this->first_name = '';
        $this->last_name = '';
        $this->email = '';
        $this->phone = '';
        $this->selectedRole = '';
        $this->selectedPermissions = [];
        $this->resetErrorBag();
    }

    public function render(): View
    {
        $users = User::query()
            ->with('roles')
            ->whereDoesntHave('roles', fn ($q) => $q->where('slug', 'student'))
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('first_name', 'like', "%{$this->search}%")
                    ->orWhere('last_name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            }))
            ->when($this->roleFilter, fn ($q) => $q->whereHas('roles', fn ($r) => $r->where('slug', $this->roleFilter)))
            ->latest()
            ->paginate(15);

        $roles = Role::query()
            ->where('is_active', true)
            ->whereIn('slug', self::ALLOWED_ROLE_SLUGS)
            ->get();

        $groupedPermissions = Permission::query()
            ->orderBy('group')
            ->orderBy('id')
            ->get()
            ->groupBy('group');

        return view('livewire.admin.user-manager', [
            'users' => $users,
            'roles' => $roles,
            'groupedPermissions' => $groupedPermissions,
        ]);
    }
}
