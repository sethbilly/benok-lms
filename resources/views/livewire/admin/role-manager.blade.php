<div>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Role Management</h2>
            <p class="text-sm text-gray-500">Configure system roles and permissions</p>
        </div>
        @if(auth()->user()->hasPermission('roles.add'))
            <button wire:click="openModal" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition">
                Add Role
            </button>
        @endif
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-md bg-green-50 border border-green-200 p-3 text-sm text-green-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-800">{{ session('error') }}</div>
    @endif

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
                        @if(auth()->user()->hasPermission('roles.edit'))
                            <button wire:click="openModal({{ $role->id }})" class="text-indigo-600 hover:text-indigo-800" title="Edit Role">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                        @endif
                        @if(auth()->user()->hasPermission('roles.configure_permissions'))
                            <button wire:click="openPermissionModal({{ $role->id }})" class="text-indigo-600 hover:text-indigo-800" title="Configure Permissions">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </button>
                        @endif
                        @if(auth()->user()->hasPermission('roles.delete') && !in_array($role->slug, ['administrator', 'student', 'instructor']))
                            <button wire:click="deleteRole({{ $role->id }})" wire:confirm="Delete this role?" class="text-red-600 hover:text-red-800" title="Delete Role">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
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

    @if($showPermissionModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="w-full max-w-2xl rounded-2xl bg-white p-6 shadow-xl mx-4 max-h-[90vh] flex flex-col">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Manage Role Permissions</h3>
                <p class="text-sm text-gray-500 mb-4">Select the permissions to assign to this role.</p>
                
                <div class="flex-1 overflow-y-auto mb-4">
                    @foreach($groupedPermissions as $group => $perms)
                        <div class="mb-4">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                    {{ ucwords(str_replace('_', ' ', $group)) }}
                                </h4>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 p-3 bg-gray-50 rounded-lg">
                                @foreach($perms as $permission)
                                    <label class="inline-flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                                        <input type="checkbox"
                                               wire:model="selectedPermissions"
                                               value="{{ $permission->id }}"
                                               class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" 
                                               {{ in_array($permission->id, $selectedPermissions) ? 'checked' : '' }} />
                                        <span>{{ $permission->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" wire:click="$set('showPermissionModal', false)" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Cancel</button>
                    <button type="button" wire:click="savePermissions" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">Save Permissions</button>
                </div>
            </div>
        </div>
    @endif
</div>