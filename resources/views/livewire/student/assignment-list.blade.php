<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Assignments</h2>
        <p class="text-sm text-gray-500">View and submit your course assignments</p>
    </div>

    <div class="space-y-4">
        @forelse($assignments as $assignment)
            @php $submission = $assignment->submissions->first(); @endphp
            <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 p-5">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="text-sm font-semibold text-gray-900">{{ $assignment->title }}</h3>
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium {{ $assignment->type === 'quiz' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">{{ ucfirst($assignment->type) }}</span>
                        </div>
                        <p class="text-xs text-gray-500">{{ $assignment->course->code ?? '' }} - {{ $assignment->course->title ?? '' }}</p>
                    </div>
                    <div class="text-right">
                        @if($submission)
                            @if($submission->isGraded())
                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-700">{{ $submission->marks }}/{{ $assignment->total_marks }}</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-700">Submitted</span>
                            @endif
                        @else
                            <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600">Not Submitted</span>
                        @endif
                    </div>
                </div>

                @if($assignment->description)
                    <p class="text-xs text-gray-500 mb-3">{{ Str::limit($assignment->description, 200) }}</p>
                @endif

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4 text-xs text-gray-400">
                        <span>{{ $assignment->total_marks }} marks</span>
                        @if($assignment->due_date)
                            <span class="{{ $assignment->isOverdue() ? 'text-red-500 font-medium' : '' }}">
                                Due: {{ $assignment->due_date->format('M d, Y h:i A') }}
                                @if($assignment->isOverdue()) (Overdue) @endif
                            </span>
                        @endif
                    </div>
                    <div>
                        @if($submission && $submission->isGraded() && $submission->feedback)
                            <div class="text-xs text-gray-500 mb-2">
                                <span class="font-medium">Feedback:</span> {{ $submission->feedback }}
                            </div>
                        @endif
                        @if(!$submission)
                            <button wire:click="openSubmitModal({{ $assignment->id }})" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-indigo-700 transition">
                                Submit
                            </button>
                        @elseif(!$submission->isGraded())
                            <button wire:click="openSubmitModal({{ $assignment->id }})" class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 transition">
                                Resubmit
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-xl bg-white p-12 shadow-sm ring-1 ring-gray-900/5 text-center">
                <p class="text-sm text-gray-400">No assignments available. Enroll in courses to see assignments.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $assignments->links() }}</div>

    {{-- Submit Modal --}}
    @if($showSubmitModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl mx-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Submit Assignment</h3>
                <form wire:submit="submitAssignment" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Your Answer / Notes</label>
                        <textarea wire:model="submissionContent" rows="4" placeholder="Type your answer here..."
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Attachment (Optional)</label>
                        <input wire:model="submissionFile" type="file" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-600 hover:file:bg-indigo-100" />
                        <div wire:loading wire:target="submissionFile" class="mt-1 text-xs text-indigo-600">Uploading...</div>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="$set('showSubmitModal', false)" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Cancel</button>
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
