<?php

namespace App\Livewire\Admin;

use App\Models\Role;
use Illuminate\Support\Str;
use Livewire\Component;

class RoleManager extends Component
{
    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $slug = '';

    public string $description = '';

    public bool $is_active = true;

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
        }
        $this->showModal = true;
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
            $rules['slug'][] = 'unique:roles,slug,' . $this->editingId;
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description ?: null,
            'is_active' => $this->is_active,
        ];

        if ($this->editingId) {
            Role::query()->findOrFail($this->editingId)->update($data);
        } else {
            Role::query()->create($data);
        }

        $this->showModal = false;
        $this->resetForm();
        session()->flash('success', 'Role saved successfully.');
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
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('livewire.admin.role-manager', [
            'roles' => Role::query()->withCount('users')->get(),
        ]);
    }
}
