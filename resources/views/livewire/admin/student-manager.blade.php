<div>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Student Management</h2>
            <p class="text-sm text-gray-500">Manage student accounts and bulk-import via CSV or Excel</p>
        </div>
        <div class="flex gap-2">
            @if(auth()->user()->hasPermission('students.bulk_upload'))
                <button wire:click="openBulkModal" type="button" class="inline-flex items-center gap-2 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5-5m0 0l5 5m-5-5v12"/></svg>
                    Bulk Upload
                </button>
            @endif
            @if(auth()->user()->hasPermission('students.add'))
                <button wire:click="openCreateModal" type="button" class="inline-flex items-center gap-2 rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Student
                </button>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-md bg-green-50 border border-green-200 p-3 text-sm text-green-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-800">{{ session('error') }}</div>
    @endif

    <div class="mb-4 flex flex-col sm:flex-row gap-3">
        <div class="flex-1">
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Search students by name, email, or student number..."
                   class="block w-full rounded-md border-0 py-1.5 px-3 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm">
        </div>
        <select wire:model.live="statusFilter" class="rounded-md border-0 py-1.5 px-3 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600">
            <option value="all">All</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                        <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Email</th>
                        <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Phone</th>
                        <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Student Number</th>
                        <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                        <th class="px-3 py-3.5 text-right text-sm font-semibold text-gray-900 pr-6">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($students as $student)
                        <tr>
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                                {{ $student->first_name }} {{ $student->last_name }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $student->email }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $student->phone ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $student->student_number ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium {{ $student->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $student->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-right pr-6 space-x-3">
                                @if(auth()->user()->hasPermission('students.edit'))
                                    <button wire:click="editStudent({{ $student->id }})" class="text-indigo-600 hover:text-indigo-900" title="Edit Student">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                @endif
                                @if(auth()->user()->hasPermission('students.deactivate'))
                                    <button wire:click="toggleActive({{ $student->id }})" class="text-gray-600 hover:text-gray-900" title="{{ $student->is_active ? 'Deactivate Student' : 'Activate Student' }}">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-sm text-gray-500">No students found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $students->links() }}</div>

    {{-- Create / Edit Modal --}}
    @if($showCreateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4" wire:key="create-modal">
            <div class="w-full max-w-lg rounded-2xl bg-white shadow-xl ring-1 ring-gray-900/5">
                <div class="flex items-center justify-between border-b px-6 py-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $editingStudentId ? 'Edit Student' : 'Add Student' }}</h3>
                    <button wire:click="closeCreateModal" type="button" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form wire:submit="saveStudent" class="space-y-4 px-6 py-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700">First Name <span class="text-red-500">*</span></label>
                            <input wire:model="first_name" type="text" class="mt-1 block w-full rounded-md border-0 py-1.5 px-3 text-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600" />
                            @error('first_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700">Last Name <span class="text-red-500">*</span></label>
                            <input wire:model="last_name" type="text" class="mt-1 block w-full rounded-md border-0 py-1.5 px-3 text-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600" />
                            @error('last_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700">Email <span class="text-red-500">*</span></label>
                        <input wire:model="email" type="email" class="mt-1 block w-full rounded-md border-0 py-1.5 px-3 text-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600" />
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700">Phone</label>
                            <input wire:model="phone" type="text" class="mt-1 block w-full rounded-md border-0 py-1.5 px-3 text-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600" />
                            @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700">Student Number</label>
                            <input wire:model="student_number" type="text" placeholder="Auto-generated if blank" class="mt-1 block w-full rounded-md border-0 py-1.5 px-3 text-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600" />
                            @error('student_number') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    @unless($editingStudentId)
                        <p class="rounded-md bg-indigo-50 border border-indigo-200 px-3 py-2 text-xs text-indigo-800">
                            A temporary password will be auto-generated and emailed to the student. They will be required to reset it on first login.
                        </p>
                    @endunless

                    <div class="flex justify-end gap-2 pt-2 border-t">
                        <button wire:click="closeCreateModal" type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                            <span wire:loading.remove wire:target="saveStudent">{{ $editingStudentId ? 'Save Changes' : 'Create Student' }}</span>
                            <span wire:loading wire:target="saveStudent">Saving...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Bulk Upload Modal --}}
    @if($showBulkModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4" wire:key="bulk-modal">
            <div class="w-full max-w-lg rounded-2xl bg-white shadow-xl ring-1 ring-gray-900/5">
                <div class="flex items-center justify-between border-b px-6 py-4">
                    <h3 class="text-lg font-semibold text-gray-900">Bulk Import Students</h3>
                    <button wire:click="closeBulkModal" type="button" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form wire:submit="uploadBulk" class="space-y-4 px-6 py-5">
                    <div class="rounded-lg bg-indigo-50 border border-indigo-200 p-3 text-xs text-indigo-800">
                        <p class="font-semibold">Required columns:</p>
                        <p class="mt-1"><code class="bg-white px-1 rounded">first_name</code>, <code class="bg-white px-1 rounded">last_name</code>, <code class="bg-white px-1 rounded">email</code></p>
                        <p class="mt-1"><span class="font-semibold">Optional:</span> <code class="bg-white px-1 rounded">phone</code>, <code class="bg-white px-1 rounded">student_number</code></p>
                        <p class="mt-2">Each student receives an emailed default password and is required to reset it on first login.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">CSV or Excel file (max 5 MB)</label>
                        <input wire:model="bulkFile" type="file" accept=".csv,.txt,.xlsx,.xls" class="block w-full text-sm text-gray-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                        @error('bulkFile') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        <div wire:loading wire:target="bulkFile" class="mt-1 text-xs text-gray-500">Uploading...</div>
                    </div>

                    <a href="{{ route('admin.students.template') }}" class="inline-flex items-center gap-1 text-xs font-medium text-indigo-600 hover:text-indigo-800">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/></svg>
                        Download CSV template
                    </a>

                    <div class="flex justify-end gap-2 pt-2 border-t">
                        <button wire:click="closeBulkModal" type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Cancel</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="uploadBulk,bulkFile" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 disabled:opacity-50">
                            <span wire:loading.remove wire:target="uploadBulk">Import</span>
                            <span wire:loading wire:target="uploadBulk">Importing...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>