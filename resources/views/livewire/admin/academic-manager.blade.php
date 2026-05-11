<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Academic Management</h2>
        <p class="text-sm text-gray-500">Manage academic years, semesters, and student levels</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Academic Years --}}
        <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
            <div class="flex items-center justify-between border-b px-6 py-4">
                <h3 class="font-semibold text-gray-900">Academic Years</h3>
                <button wire:click="openYearModal" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-indigo-700 transition">Add Year</button>
            </div>
            <div class="divide-y">
                @forelse($academicYears as $year)
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-gray-900">{{ $year->name }}</span>
                                @if($year->is_current)
                                    <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-700">Current</span>
                                @endif
                            </div>
                            <div class="flex gap-2">
                                <button wire:click="openYearModal({{ $year->id }})" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">Edit</button>
                                <button wire:click="deleteYear({{ $year->id }})" wire:confirm="Delete this academic year?" class="text-xs text-red-600 hover:text-red-800 font-medium">Delete</button>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500">{{ $year->start_date->format('M d, Y') }} - {{ $year->end_date->format('M d, Y') }}</p>
                        @if($year->semesters->isNotEmpty())
                            <div class="mt-2 space-y-1">
                                @foreach($year->semesters as $semester)
                                    <div class="flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs text-gray-700">{{ $semester->name }}</span>
                                            @if($semester->is_current)
                                                <span class="inline-flex items-center rounded-full bg-blue-100 px-1.5 py-0.5 text-[10px] font-medium text-blue-700">Active</span>
                                            @endif
                                        </div>
                                        <div class="flex gap-2">
                                            <button wire:click="openSemesterModal({{ $semester->id }})" class="text-[10px] text-indigo-600 hover:text-indigo-800 font-medium">Edit</button>
                                            <button wire:click="deleteSemester({{ $semester->id }})" wire:confirm="Delete this semester?" class="text-[10px] text-red-600 hover:text-red-800 font-medium">Delete</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="px-6 py-8 text-center text-sm text-gray-400">No academic years yet</p>
                @endforelse
            </div>
            <div class="border-t px-6 py-3">
                <button wire:click="openSemesterModal" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">+ Add Semester</button>
            </div>
        </div>

        {{-- Student Levels --}}
        <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
            <div class="flex items-center justify-between border-b px-6 py-4">
                <h3 class="font-semibold text-gray-900">Student Levels</h3>
                <button wire:click="openLevelModal" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-indigo-700 transition">Add Level</button>
            </div>
            <div class="divide-y">
                @forelse($studentLevels as $level)
                    <div class="flex items-center justify-between px-6 py-3">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $level->name }}</p>
                            <p class="text-xs text-gray-500">{{ $level->slug }} &middot; Order: {{ $level->sort_order }}</p>
                        </div>
                        <div class="flex gap-2">
                            <button wire:click="openLevelModal({{ $level->id }})" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">Edit</button>
                            <button wire:click="deleteLevel({{ $level->id }})" wire:confirm="Delete this level?" class="text-xs text-red-600 hover:text-red-800 font-medium">Delete</button>
                        </div>
                    </div>
                @empty
                    <p class="px-6 py-8 text-center text-sm text-gray-400">No student levels yet</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Academic Year Modal --}}
    @if($showYearModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl mx-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $editingYearId ? 'Edit' : 'Add' }} Academic Year</h3>
                <form wire:submit="saveYear" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Name</label>
                        <input wire:model="yearName" type="text" placeholder="e.g. 2024/2025" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('yearName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Start Date</label>
                            <input wire:model="yearStart" type="date" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                            @error('yearStart') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">End Date</label>
                            <input wire:model="yearEnd" type="date" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                            @error('yearEnd') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <label class="flex items-center gap-2">
                        <input wire:model="yearIsCurrent" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600" />
                        <span class="text-sm text-gray-700">Set as current academic year</span>
                    </label>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="$set('showYearModal', false)" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Semester Modal --}}
    @if($showSemesterModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl mx-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $editingSemesterId ? 'Edit' : 'Add' }} Semester</h3>
                <form wire:submit="saveSemester" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Academic Year</label>
                        <select wire:model="semesterYearId" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            <option value="">Select Year</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}">{{ $year->name }}</option>
                            @endforeach
                        </select>
                        @error('semesterYearId') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Name</label>
                        <input wire:model="semesterName" type="text" placeholder="e.g. First Semester" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('semesterName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Start Date</label>
                            <input wire:model="semesterStart" type="date" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">End Date</label>
                            <input wire:model="semesterEnd" type="date" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        </div>
                    </div>
                    <label class="flex items-center gap-2">
                        <input wire:model="semesterIsCurrent" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600" />
                        <span class="text-sm text-gray-700">Set as current semester</span>
                    </label>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="$set('showSemesterModal', false)" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Level Modal --}}
    @if($showLevelModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl mx-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $editingLevelId ? 'Edit' : 'Add' }} Student Level</h3>
                <form wire:submit="saveLevel" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Name</label>
                        <input wire:model="levelName" type="text" placeholder="e.g. Level 100" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('levelName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Slug</label>
                        <input wire:model="levelSlug" type="text" placeholder="e.g. level-100" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('levelSlug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Sort Order</label>
                        <input wire:model="levelSortOrder" type="number" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="$set('showLevelModal', false)" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
