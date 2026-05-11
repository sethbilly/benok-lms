<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">My Courses</h2>
        <p class="text-sm text-gray-500">View your enrolled courses, materials, and track progress</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Course List --}}
        <div class="lg:col-span-1">
            <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                <div class="border-b px-4 py-3">
                    <h3 class="text-sm font-semibold text-gray-900">Enrolled Courses</h3>
                </div>
                <div class="divide-y">
                    @forelse($enrollments as $enrollment)
                        <button wire:click="selectCourse({{ $enrollment->id }})" class="w-full px-4 py-3 text-left hover:bg-gray-50 transition {{ $selectedCourseId === $enrollment->course_id ? 'bg-indigo-50 border-l-2 border-indigo-600' : '' }}">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium {{ $selectedCourseId === $enrollment->course_id ? 'text-indigo-700' : 'text-gray-900' }}">{{ $enrollment->course->title ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-500">{{ $enrollment->course->code ?? '' }}</p>
                                </div>
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium
                                    {{ $enrollment->status === 'approved' ? 'bg-green-100 text-green-700' : ($enrollment->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                            </div>
                            @if($enrollment->status === 'approved')
                                <div class="mt-2 flex items-center gap-2">
                                    <div class="h-1.5 flex-1 rounded-full bg-gray-200 overflow-hidden">
                                        <div class="h-full rounded-full bg-indigo-600 transition-all" style="width: {{ $enrollment->progress_percentage }}%"></div>
                                    </div>
                                    <span class="text-[10px] text-gray-400">{{ $enrollment->progress_percentage }}%</span>
                                </div>
                            @endif
                        </button>
                    @empty
                        <p class="px-4 py-8 text-center text-sm text-gray-400">No courses yet. <a href="{{ route('student.courses') }}" class="text-indigo-600 hover:text-indigo-800">Browse courses</a></p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Course Detail --}}
        <div class="lg:col-span-2">
            @if($selectedEnrollment && $selectedEnrollment->status === 'approved')
                @php $course = $selectedEnrollment->course; @endphp
                <div class="space-y-6">
                    {{-- Course Header --}}
                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5">
                        <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700">{{ $course->code }}</span>
                        <h3 class="mt-2 text-lg font-semibold text-gray-900">{{ $course->title }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ $course->description ?? 'No description' }}</p>
                        @if($course->instructors->isNotEmpty())
                            <p class="mt-2 text-xs text-gray-400">Instructor: {{ $course->instructors->pluck('name')->join(', ') }}</p>
                        @endif
                    </div>


                    {{-- Course-Level Materials (not assigned to any module) --}}
                    @php $courseMaterials = $course->materials->whereNull('course_module_id'); @endphp
                    @if($courseMaterials->isNotEmpty())
                        <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                            <div class="flex items-center gap-3 border-b px-6 py-4">
                                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                </div>
                                <h4 class="font-medium text-gray-900">Course Materials</h4>
                            </div>
                            <div class="divide-y">
                                @foreach($courseMaterials as $material)
                                    <div class="flex items-center justify-between px-6 py-3">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100 text-gray-500">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $material->title }}</p>
                                                <p class="text-xs text-gray-500">{{ Str::afterLast($material->file_type ?? '', '/') }} @if($material->file_size) &middot; {{ number_format($material->file_size / 1024, 1) }} KB @endif</p>
                                            </div>
                                        </div>
                                        <a href="{{ route('student.materials.show', $material) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-xs font-medium text-indigo-600 hover:text-indigo-800">
                                            View
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Modules with completion tracking --}}
                    @forelse($course->modules as $module)
                        <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                            <div class="flex items-center justify-between border-b px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($completedModuleIds->contains($module->id))
                                        <button wire:click="uncompleteModule({{ $module->id }})" class="flex h-6 w-6 items-center justify-center rounded-full bg-green-500 text-white hover:bg-green-600 transition" title="Mark as incomplete">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </button>
                                    @else
                                        <button wire:click="completeModule({{ $module->id }})" class="flex h-6 w-6 items-center justify-center rounded-full border-2 border-gray-300 hover:border-green-500 transition" title="Mark as complete">
                                        </button>
                                    @endif
                                    <h4 class="font-medium text-gray-900 {{ $completedModuleIds->contains($module->id) ? 'line-through text-gray-400' : '' }}">{{ $module->title }}</h4>
                                </div>
                            </div>
                            @if($module->description)
                                <p class="px-6 py-2 text-xs text-gray-500">{{ $module->description }}</p>
                            @endif
                            <div class="divide-y">
                                @foreach($module->materials as $material)
                                    <div class="flex items-center justify-between px-6 py-3">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100 text-gray-500">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $material->title }}</p>
                                                <p class="text-xs text-gray-500">{{ Str::afterLast($material->file_type ?? '', '/') }} @if($material->file_size) &middot; {{ number_format($material->file_size / 1024, 1) }} KB @endif</p>
                                            </div>
                                        </div>
                                        <a href="{{ route('student.materials.show', $material) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-xs font-medium text-indigo-600 hover:text-indigo-800">
                                            View
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        @if($courseMaterials->isEmpty())
                            <div class="rounded-xl bg-white p-8 shadow-sm ring-1 ring-gray-900/5 text-center">
                                <p class="text-sm text-gray-400">No materials or modules available for this course yet.</p>
                            </div>
                        @endif
                    @endforelse
                </div>
            @elseif($selectedEnrollment && $selectedEnrollment->status === 'pending')
                <div class="rounded-xl bg-white p-12 shadow-sm ring-1 ring-gray-900/5 text-center">
                    <div class="flex h-16 w-16 mx-auto items-center justify-center rounded-full bg-amber-50 text-amber-500 mb-4">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Enrollment Pending</h3>
                    <p class="mt-2 text-sm text-gray-500">Your enrollment is awaiting admin approval. You'll be able to access course content once approved.</p>
                </div>
            @else
                <div class="rounded-xl bg-white p-12 shadow-sm ring-1 ring-gray-900/5 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <p class="mt-4 text-sm text-gray-500">Select a course to view its content and track your progress</p>
                </div>
            @endif
        </div>
    </div>
</div>
