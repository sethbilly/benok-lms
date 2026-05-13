<?php

namespace App\Livewire\Admin;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Component;

class RoleManager extends Component
{
    public bool $showModal = false;

    public bool $showPermissionModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $slug = '';

    public string $description = '';

    public bool $is_active = true;

    public array $selectedPermissions = [];

    public function openModal(?int $id = null): void
    {
        $this->resetForm();
        if ($id) {
            $role = Role::query()->findOrFail($id);
            $this->editingId = $id;
            $this->name = $role->name;
            $this->slug = $role->slug;
            $this->description = $role->description ?? '';
            $this->is_active = $role->is_active;

            // Load permissions for this role
            $this->selectedPermissions = $role->permissions->pluck('id')->toArray();
        }
        $this->showModal = true;
    }

    public function openPermissionModal(int $roleId): void
    {
        $this->editingId = $roleId;
        $role = Role::query()->with('permissions')->findOrFail($roleId);
        $this->selectedPermissions = $role->permissions->pluck('id')->toArray();
        $this->showPermissionModal = true;
    }

    public function updatedName(): void
    {
        if (! $this->editingId) {
            $this->slug = Str::slug($this->name);
        }
    }

    public function saveRole(): void
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
        ];

        if (! $this->editingId) {
            $rules['slug'][] = 'unique:roles';
        } else {
            $rules['slug'][] = 'unique:roles,slug,'.$this->editingId;
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description ?: null,
            'is_active' => $this->is_active,
        ];

        if ($this->editingId) {
            $role = Role::query()->findOrFail($this->editingId);
            $role->update($data);
            // Sync permissions
            $role->permissions()->sync($this->selectedPermissions);
        } else {
            $role = Role::query()->create($data);
        }

        $this->showModal = false;
        $this->resetForm();
        session()->flash('success', 'Role saved successfully.');
    }

    public function savePermissions(): void
    {
        $this->validate([
            'selectedPermissions' => ['array'],
            'selectedPermissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        if ($this->editingId) {
            $role = Role::query()->findOrFail($this->editingId);
            $role->permissions()->sync($this->selectedPermissions);
        }

        $this->showPermissionModal = false;
        session()->flash('success', 'Permissions updated successfully.');
    }

    public function toggleActive(int $id): void
    {
        $role = Role::query()->findOrFail($id);
        $role->update(['is_active' => ! $role->is_active]);
    }

    public function deleteRole(int $id): void
    {
        $role = Role::query()->findOrFail($id);
        if (in_array($role->slug, ['administrator', 'student', 'instructor'])) {
            session()->flash('error', 'Cannot delete system roles.');

            return;
        }
        $role->delete();
        session()->flash('success', 'Role deleted.');
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->slug = '';
        $this->description = '';
        $this->is_active = true;
        $this->selectedPermissions = [];
    }

    public function render(): View
    {
        $groupedPermissions = Permission::query()
            ->orderBy('group')
            ->orderBy('id')
            ->get()
            ->groupBy('group');

        return view('livewire.admin.role-manager', [
            'roles' => Role::query()->withCount('users')->get(),
            'permissions' => Permission::all(),
            'groupedPermissions' => $groupedPermissions,
        ]);
    }
}
