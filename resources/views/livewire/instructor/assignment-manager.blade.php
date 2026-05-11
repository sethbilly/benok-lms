<div>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Assignments</h2>
            <p class="text-sm text-gray-500">Create assignments and grade student submissions</p>
        </div>
        <button wire:click="openModal" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition">
            Create Assignment
        </button>
    </div>

    <div class="mb-6">
        <select wire:model.live="courseFilter" class="rounded-lg border border-gray-300 px-4 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
            <option value="">All Courses</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->title }}</option>
            @endforeach
        </select>
    </div>

    <div class="space-y-4">
        @forelse($assignments as $assignment)
            <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                <div class="p-5">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="text-sm font-semibold text-gray-900">{{ $assignment->title }}</h3>
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium {{ $assignment->type === 'quiz' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">{{ ucfirst($assignment->type) }}</span>
                            </div>
                            <p class="text-xs text-gray-500">{{ $assignment->course->code ?? '' }} &middot; {{ $assignment->total_marks }} marks</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button wire:click="togglePublish({{ $assignment->id }})" class="text-xs font-medium px-2 py-1 rounded-full {{ $assignment->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $assignment->is_published ? 'Published' : 'Draft' }}
                            </button>
                            <button wire:click="openModal({{ $assignment->id }})" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">Edit</button>
                            <button wire:click="deleteAssignment({{ $assignment->id }})" wire:confirm="Delete this assignment?" class="text-xs text-red-600 hover:text-red-800 font-medium">Delete</button>
                        </div>
                    </div>
                    @if($assignment->description)
                        <p class="text-xs text-gray-500 mb-3">{{ Str::limit($assignment->description, 150) }}</p>
                    @endif
                    <div class="flex items-center gap-4 text-xs text-gray-400">
                        @if($assignment->due_date)
                            <span class="{{ $assignment->isOverdue() ? 'text-red-500' : '' }}">Due: {{ $assignment->due_date->format('M d, Y h:i A') }}</span>
                        @endif
                        <span>{{ $assignment->submissions_count }} submissions</span>
                    </div>
                </div>

                {{-- Submissions --}}
                @if($assignment->submissions->isNotEmpty())
                    <div class="border-t">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-5 py-2 text-left text-xs font-medium text-gray-500">Student</th>
                                    <th class="px-5 py-2 text-left text-xs font-medium text-gray-500">Submitted</th>
                                    <th class="px-5 py-2 text-left text-xs font-medium text-gray-500">Grade</th>
                                    <th class="px-5 py-2 text-right text-xs font-medium text-gray-500">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($assignment->submissions as $submission)
                                    <tr>
                                        <td class="px-5 py-2 text-xs text-gray-900">{{ $submission->student->name ?? 'N/A' }}</td>
                                        <td class="px-5 py-2 text-xs text-gray-500">{{ $submission->submitted_at?->format('M d, Y') ?? 'N/A' }}</td>
                                        <td class="px-5 py-2">
                                            @if($submission->isGraded())
                                                <span class="text-xs font-medium text-green-600">{{ $submission->marks }}/{{ $assignment->total_marks }}</span>
                                            @else
                                                <span class="text-xs text-amber-600">Ungraded</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-2 text-right">
                                            <button wire:click="openGradeModal({{ $submission->id }})" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">
                                                {{ $submission->isGraded() ? 'Update Grade' : 'Grade' }}
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @empty
            <div class="rounded-xl bg-white p-12 shadow-sm ring-1 ring-gray-900/5 text-center">
                <p class="text-sm text-gray-400">No assignments found</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $assignments->links() }}</div>

    {{-- Create/Edit Modal --}}
    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl mx-4 max-h-[90vh] overflow-y-auto">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $editingId ? 'Edit' : 'Create' }} Assignment</h3>
                <form wire:submit="saveAssignment" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Title</label>
                        <input wire:model="title" type="text" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Course</label>
                        <select wire:model="course_id" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                            <option value="">Select Course</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->title }}</option>
                            @endforeach
                        </select>
                        @error('course_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea wire:model="description" rows="3" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"></textarea>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Type</label>
                            <select wire:model="type" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
                                <option value="assignment">Assignment</option>
                                <option value="quiz">Quiz</option>
                                <option value="exam">Exam</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Total Marks</label>
                            <input wire:model="total_marks" type="number" min="1" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Due Date</label>
                            <input wire:model="due_date" type="datetime-local" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Attachment (Optional)</label>
                        <input wire:model="attachment" type="file" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-600 hover:file:bg-indigo-100" />
                        <div wire:loading wire:target="attachment" class="mt-1 text-xs text-indigo-600">Uploading...</div>
                    </div>
                    <label class="flex items-center gap-2">
                        <input wire:model="is_published" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600" />
                        <span class="text-sm text-gray-700">Publish immediately</span>
                    </label>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="$set('showModal', false)" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Grade Modal --}}
    @if($showGradeModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl mx-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Grade Submission</h3>
                <form wire:submit="saveGrade" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Marks</label>
                        <input wire:model="gradingMarks" type="number" min="0" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
                        @error('gradingMarks') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Feedback</label>
                        <textarea wire:model="gradingFeedback" rows="3" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"></textarea>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="$set('showGradeModal', false)" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">Save Grade</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
