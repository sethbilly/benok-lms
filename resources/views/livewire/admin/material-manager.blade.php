<div>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Course Materials</h2>
            <p class="text-sm text-gray-500">Upload and manage course materials (PDF, Video, DOCX, Audio)</p>
        </div>
        @if(auth()->user()->hasPermission('materials.upload'))
            <button wire:click="openModal" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition">
                Upload Material
            </button>
        @endif
    </div>

    <div class="mb-6 flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search materials..."
                class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
        </div>
        <select wire:model.live="courseFilter" class="rounded-lg border border-gray-300 px-4 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
            <option value="">All Courses</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->title }}</option>
            @endforeach
        </select>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Material</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Course</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Access</th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($materials as $material)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-gray-900">{{ $material->title }}</p>
                            <p class="text-xs text-gray-500">{{ $material->file_name }} &middot; {{ number_format($material->file_size / 1024, 1) }} KB</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $material->course->code ?? 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-gray-100 text-gray-700">
                                {{ Str::afterLast($material->file_type, '/') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <button wire:click="toggleDownloadable({{ $material->id }})" class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium cursor-pointer
                                {{ $material->is_downloadable ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $material->is_downloadable ? 'Downloadable' : 'View Only' }}
                            </button>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if(auth()->user()->hasPermission('materials.delete'))
                                <button wire:click="deleteMaterial({{ $material->id }})" wire:confirm="Delete this material?" class="text-red-600 hover:text-red-800" title="Delete Material">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-400">No materials found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t px-6 py-3">{{ $materials->links() }}</div>
    </div>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl mx-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Upload Material</h3>
                <form wire:submit="saveMaterial" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Title @if(!$editingId)<span class="text-gray-400 font-normal">(optional for multiple files)</span>@endif</label>
                        <input wire:model="title" type="text" placeholder="{{ $editingId ? '' : 'Leave blank to use file names' }}" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Course</label>
                        <select wire:model.live="course_id" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            <option value="">Select Course</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->title }}</option>
                            @endforeach
                        </select>
                        @error('course_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    @if($modules->isNotEmpty())
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Module (Optional)</label>
                            <select wire:model="course_module_id" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                                <option value="">No Module</option>
                                @foreach($modules as $module)
                                    <option value="{{ $module->id }}">{{ $module->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea wire:model="description" rows="2" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ $editingId ? 'File' : 'Files' }} (PDF, Video, DOCX, PPTX, Audio)</label>
                        <input wire:model="files" type="file" {{ $editingId ? '' : 'multiple' }} accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.mp4,.mp3,.wav,.avi,.mov" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-600 hover:file:bg-indigo-100" />
                        @error('files') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        @error('files.*') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        <div wire:loading wire:target="files" class="mt-1 text-xs text-indigo-600">Uploading...</div>
                    </div>
                    <label class="flex items-center gap-2">
                        <input wire:model="is_downloadable" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600" />
                        <span class="text-sm text-gray-700">Allow download (default: view only)</span>
                    </label>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="$set('showModal', false)" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
