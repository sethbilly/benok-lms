<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Instructor Dashboard</h2>
        <p class="text-sm text-gray-500">Overview of your courses and student activity</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $courses->count() }}</p>
                    <p class="text-sm text-gray-500">My Courses</p>
                </div>
            </div>
        </div>
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalStudents }}</p>
                    <p class="text-sm text-gray-500">Students</p>
                </div>
            </div>
        </div>
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalAssignments }}</p>
                    <p class="text-sm text-gray-500">Assignments</p>
                </div>
            </div>
        </div>
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $pendingSubmissions }}</p>
                    <p class="text-sm text-gray-500">Pending Grading</p>
                </div>
            </div>
        </div>
    </div>

    {{-- My Courses --}}
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">My Courses</h3>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($courses as $course)
                <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-900/5">
                    <div class="flex items-start justify-between mb-2">
                        <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700">{{ $course->code }}</span>
                        <span class="text-xs text-gray-400">{{ $course->credit_hours }} Credits</span>
                    </div>
                    <h4 class="text-sm font-semibold text-gray-900 mb-2">{{ $course->title }}</h4>
                    <div class="flex items-center gap-4 text-xs text-gray-500">
                        <span>{{ $course->enrollments_count }} Students</span>
                        <span>{{ $course->modules_count }} Modules</span>
                        <span>{{ $course->assignments_count }} Assignments</span>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-sm text-gray-400">No courses assigned yet</div>
            @endforelse
        </div>
    </div>

    {{-- Recent Submissions --}}
    <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
        <div class="border-b px-6 py-4">
            <h3 class="font-semibold text-gray-900">Recent Submissions</h3>
        </div>
        <div class="divide-y">
            @forelse($recentSubmissions as $submission)
                <div class="flex items-center justify-between px-6 py-3">
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $submission->student->name ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-500">{{ $submission->assignment->title ?? '' }} &middot; {{ $submission->assignment->course->code ?? '' }}</p>
                    </div>
                    <div class="text-right">
                        @if($submission->isGraded())
                            <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-700">{{ $submission->marks }}/{{ $submission->assignment->total_marks }}</span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-700">Pending</span>
                        @endif
                        <p class="text-[10px] text-gray-400 mt-0.5">{{ $submission->submitted_at?->diffForHumans() ?? '' }}</p>
                    </div>
                </div>
            @empty
                <p class="px-6 py-8 text-center text-sm text-gray-400">No submissions yet</p>
            @endforelse
        </div>
    </div>
</div>
