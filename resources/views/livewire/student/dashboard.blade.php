<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Student Dashboard</h2>
        <p class="text-sm text-gray-500">Track your courses, assignments, and progress</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $enrolledCourses }}</p>
                    <p class="text-sm text-gray-500">Enrolled Courses</p>
                </div>
            </div>
        </div>
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $pendingEnrollments }}</p>
                    <p class="text-sm text-gray-500">Pending Approvals</p>
                </div>
            </div>
        </div>
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $pendingAssignments }}</p>
                    <p class="text-sm text-gray-500">Pending Assignments</p>
                </div>
            </div>
        </div>
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalSubmissions }}</p>
                    <p class="text-sm text-gray-500">Submissions</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- My Courses --}}
        <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
            <div class="border-b px-6 py-4">
                <h3 class="font-semibold text-gray-900">My Courses</h3>
            </div>
            <div class="divide-y">
                @forelse($recentEnrollments as $enrollment)
                    <div class="px-6 py-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $enrollment->course->title ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $enrollment->course->code ?? '' }}</p>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center gap-2">
                                    <div class="h-2 w-16 rounded-full bg-gray-200 overflow-hidden">
                                        <div class="h-full rounded-full bg-indigo-600" style="width: {{ $enrollment->progress_percentage }}%"></div>
                                    </div>
                                    <span class="text-xs text-gray-500">{{ $enrollment->progress_percentage }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="px-6 py-8 text-center text-sm text-gray-400">No enrolled courses yet. Browse courses to get started!</p>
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
                            <p class="text-sm font-medium text-gray-900">{{ $submission->assignment->title ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-500">{{ $submission->assignment->course->code ?? '' }}</p>
                        </div>
                        <div>
                            @if($submission->isGraded())
                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-700">{{ $submission->marks }}/{{ $submission->assignment->total_marks }}</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-700">Pending</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="px-6 py-8 text-center text-sm text-gray-400">No submissions yet</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
