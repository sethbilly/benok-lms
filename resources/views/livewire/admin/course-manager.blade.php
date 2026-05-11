<div>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Course Management</h2>
            <p class="text-sm text-gray-500">Create and manage courses, assign instructors</p>
        </div>
        <button wire:click="openModal" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition">
            Add Course
        </button>
    </div>

    <div class="mb-6">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search courses..."
            class="w-full max-w-md rounded-lg border border-gray-300 px-4 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($courses as $course)
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-900/5 hover:shadow-md transition">
                <div class="flex items-start justify-between mb-3">
                    <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700">{{ $course->code }}</span>
                    <button wire:click="togglePublish({{ $course->id }})" class="text-xs font-medium px-2 py-1 rounded-full {{ $course->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $course->is_published ? 'Published' : 'Draft' }}
                    </button>
                </div>
                <h3 class="text-sm font-semibold text-gray-900 mb-1">{{ $course->title }}</h3>
                @if($course->pathway)
                    <span class="inline-flex items-center rounded-md bg-purple-50 px-2 py-0.5 text-[10px] font-medium text-purple-700 mb-1">{{ $course->pathway->name }}</span>
                @endif
                <p class="text-xs text-gray-500 mb-3 line-clamp-2">{{ $course->description ?? 'No description' }}</p>
                <div class="flex items-center gap-4 text-xs text-gray-400 mb-3">
                    <span>{{ $course->credit_hours }} Credits</span>
                    <span>{{ $course->enrollments_count }} Students</span>
                    <span>{{ $course->modules_count }} Modules</span>
                </div>
                @if($course->instructors->isNotEmpty())
                    <div class="flex items-center gap-1 mb-3">
                        @foreach($course->instructors->take(3) as $instructor)
                            <div class="h-6 w-6 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-[10px] font-bold" title="{{ $instructor->name }}">
                                {{ strtoupper(substr($instructor->first_name, 0, 1)) }}
                            </div>
                        @endforeach
                        @if($course->instructors->count() > 3)
                            <span class="text-xs text-gray-400">+{{ $course->instructors->count() - 3 }}</span>
                        @endif
                    </div>
                @endif
                <div class="flex gap-2">
                    <button wire:click="editCourse({{ $course->id }})" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">Edit</button>
                    <button wire:click="deleteCourse({{ $course->id }})" wire:confirm="Are you sure you want to delete this course?" class="text-xs text-red-600 hover:text-red-800 font-medium">Delete</button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-sm text-gray-400">No courses found</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $courses->links() }}</div>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="w-full max-w-xl rounded-2xl bg-white p-6 shadow-xl mx-4 max-h-[90vh] overflow-y-auto">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $editingId ? 'Edit Course' : 'Create Course' }}</h3>
                <form wire:submit="saveCourse" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2 sm:col-span-1">
                            <label class="block text-sm font-medium text-gray-700">Course Code</label>
                            <input wire:model="code" type="text" placeholder="e.g. CS101" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                            @error('code') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <label class="block text-sm font-medium text-gray-700">Credit Hours</label>
                            <input wire:model="credit_hours" type="number" min="1" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Title</label>
                        <input wire:model="title" type="text" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea wire:model="description" rows="3" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pathway</label>
                        <select wire:model="pathway_id" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            <option value="">No Pathway</option>
                            @foreach($pathways as $pathway)
                                <option value="{{ $pathway->id }}">{{ $pathway->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Semester</label>
                            <select wire:model="semester_id" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                                <option value="">Select Semester</option>
                                @foreach($semesters as $semester)
                                    <option value="{{ $semester->id }}">{{ $semester->academicYear->name }} - {{ $semester->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Student Level</label>
                            <select wire:model="student_level_id" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                                <option value="">Select Level</option>
                                @foreach($levels as $level)
                                    <option value="{{ $level->id }}">{{ $level->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Assign Instructors</label>
                        <div class="max-h-32 overflow-y-auto rounded-lg border border-gray-200 p-2 space-y-1">
                            @foreach($instructors as $instructor)
                                <label class="flex items-center gap-2 rounded p-1 hover:bg-gray-50 cursor-pointer">
                                    <input wire:model="selectedInstructors" type="checkbox" value="{{ $instructor->id }}" class="h-4 w-4 rounded border-gray-300 text-indigo-600" />
                                    <span class="text-sm text-gray-700">{{ $instructor->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex items-center gap-6">
                        <label class="flex items-center gap-2">
                            <input wire:model="is_published" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600" />
                            <span class="text-sm text-gray-700">Published</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input wire:model="requires_approval" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600" />
                            <span class="text-sm text-gray-700">Requires enrollment approval</span>
                        </label>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="$set('showModal', false)" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">
                            {{ $editingId ? 'Update' : 'Create' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
