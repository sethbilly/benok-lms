<div>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Role Management</h2>
            <p class="text-sm text-gray-500">Configure system roles and permissions</p>
        </div>
        <button wire:click="openModal" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition">
            Add Role
        </button>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($roles as $role)
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-900/5">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900">{{ $role->name }}</h3>
                        <p class="text-xs text-gray-500">{{ $role->slug }}</p>
                    </div>
                    <button wire:click="toggleActive({{ $role->id }})" class="text-xs font-medium px-2 py-1 rounded-full {{ $role->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $role->is_active ? 'Active' : 'Inactive' }}
                    </button>
                </div>
                <p class="text-xs text-gray-500 mb-3">{{ $role->description ?? 'No description' }}</p>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400">{{ $role->users_count }} users</span>
                    <div class="flex gap-2">
                        <button wire:click="openModal({{ $role->id }})" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">Edit</button>
                        @if(!in_array($role->slug, ['administrator', 'student', 'instructor']))
                            <button wire:click="deleteRole({{ $role->id }})" wire:confirm="Delete this role?" class="text-xs text-red-600 hover:text-red-800 font-medium">Delete</button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl mx-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $editingId ? 'Edit' : 'Add' }} Role</h3>
                <form wire:submit="saveRole" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Name</label>
                        <input wire:model.live="name" type="text" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Slug</label>
                        <input wire:model="slug" type="text" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('slug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea wire:model="description" rows="2" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"></textarea>
                    </div>
                    <label class="flex items-center gap-2">
                        <input wire:model="is_active" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600" />
                        <span class="text-sm text-gray-700">Active</span>
                    </label>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="$set('showModal', false)" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
