<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">My Courses</h2>
        <p class="text-sm text-gray-500">Manage your course content, modules, and materials</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Course List --}}
        <div class="lg:col-span-1">
            <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                <div class="border-b px-4 py-3">
                    <h3 class="text-sm font-semibold text-gray-900">Courses</h3>
                </div>
                <div class="divide-y">
                    @forelse($courses as $course)
                        <button wire:click="selectCourse({{ $course->id }})" class="w-full px-4 py-3 text-left hover:bg-gray-50 transition {{ $selectedCourseId === $course->id ? 'bg-indigo-50 border-l-2 border-indigo-600' : '' }}">
                            <p class="text-sm font-medium {{ $selectedCourseId === $course->id ? 'text-indigo-700' : 'text-gray-900' }}">{{ $course->title }}</p>
                            <div class="flex items-center gap-3 mt-1">
                                <span class="text-xs text-gray-500">{{ $course->code }}</span>
                                <span class="text-xs text-gray-400">{{ $course->enrollments_count }} students</span>
                            </div>
                        </button>
                    @empty
                        <p class="px-4 py-8 text-center text-sm text-gray-400">No courses assigned</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Course Detail --}}
        <div class="lg:col-span-2">
            @if($selectedCourse)
                <div class="space-y-6">
                    {{-- Course Header --}}
                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700">{{ $selectedCourse->code }}</span>
                                <h3 class="mt-2 text-lg font-semibold text-gray-900">{{ $selectedCourse->title }}</h3>
                                <p class="mt-1 text-sm text-gray-500">{{ $selectedCourse->description ?? 'No description' }}</p>
                            </div>
                            <div class="flex gap-2">
                                <button wire:click="openModuleModal" class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 transition">Add Module</button>
                                <button wire:click="openMaterialModal" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-indigo-700 transition">Upload Material</button>
                            </div>
                        </div>
                    </div>

                    {{-- Modules & Materials --}}
                    @forelse($modules as $module)
                        <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                            <div class="flex items-center justify-between border-b px-6 py-4">
                                <h4 class="font-medium text-gray-900">{{ $module->title }}</h4>
                                <div class="flex gap-2">
                                    <button wire:click="openModuleModal({{ $module->id }})" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">Edit</button>
                                    <button wire:click="deleteModule({{ $module->id }})" wire:confirm="Delete this module and its materials?" class="text-xs text-red-600 hover:text-red-800 font-medium">Delete</button>
                                </div>
                            </div>
                            @if($module->description)
                                <p class="px-6 py-2 text-xs text-gray-500">{{ $module->description }}</p>
                            @endif
                            <div class="divide-y">
                                @forelse($module->materials as $material)
                                    <div class="flex items-center justify-between px-6 py-3">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100 text-gray-500">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $material->title }}</p>
                                                <p class="text-xs text-gray-500">{{ $material->file_name }} &middot; {{ number_format($material->file_size / 1024, 1) }} KB</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="text-xs {{ $material->is_downloadable ? 'text-green-600' : 'text-amber-600' }}">{{ $material->is_downloadable ? 'Downloadable' : 'View Only' }}</span>
                                            <button wire:click="deleteMaterial({{ $material->id }})" wire:confirm="Delete this material?" class="text-xs text-red-600 hover:text-red-800">Delete</button>
                                        </div>
                                    </div>
                                @empty
                                    <p class="px-6 py-4 text-center text-xs text-gray-400">No materials in this module</p>
                                @endforelse
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl bg-white p-8 shadow-sm ring-1 ring-gray-900/5 text-center">
                            <p class="text-sm text-gray-400">No modules yet. Create a module to organize your course content.</p>
                        </div>
                    @endforelse
                </div>
            @else
                <div class="rounded-xl bg-white p-12 shadow-sm ring-1 ring-gray-900/5 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <p class="mt-4 text-sm text-gray-500">Select a course from the left to manage its content</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Upload Material Modal --}}
    @if($showMaterialModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl mx-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Upload Material</h3>
                <form wire:submit="saveMaterial" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Title <span class="text-gray-400 font-normal">(optional for multiple files)</span></label>
                        <input wire:model="materialTitle" type="text" placeholder="Leave blank to use file names" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('materialTitle') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    @if($modules->isNotEmpty())
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Module (Optional)</label>
                            <select wire:model="materialModuleId" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                                <option value="">No Module</option>
                                @foreach($modules as $module)
                                    <option value="{{ $module->id }}">{{ $module->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea wire:model="materialDescription" rows="2" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Files (PDF, Video, DOCX, PPTX, Audio)</label>
                        <input wire:model="materialFiles" type="file" multiple accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.mp4,.mp3,.wav,.avi,.mov" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-600 hover:file:bg-indigo-100" />
                        @error('materialFiles') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        @error('materialFiles.*') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        <div wire:loading wire:target="materialFiles" class="mt-1 text-xs text-indigo-600">Uploading...</div>
                    </div>
                    <label class="flex items-center gap-2">
                        <input wire:model="materialIsDownloadable" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600" />
                        <span class="text-sm text-gray-700">Allow download</span>
                    </label>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="$set('showMaterialModal', false)" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Module Modal --}}
    @if($showModuleModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl mx-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $editingModuleId ? 'Edit' : 'Add' }} Module</h3>
                <form wire:submit="saveModule" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Title</label>
                        <input wire:model="moduleTitle" type="text" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('moduleTitle') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea wire:model="moduleDescription" rows="2" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"></textarea>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="$set('showModuleModal', false)" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
