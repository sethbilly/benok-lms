<div>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Browse Courses</h2>
            <p class="text-sm text-gray-500">Discover and enroll in available courses</p>
        </div>
        <p class="text-xs text-gray-400">Showing {{ $courses->count() }} of {{ $totalCount }} courses</p>
    </div>

    <div class="mb-6">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search courses by name or code..."
            class="w-full max-w-md rounded-lg border border-gray-300 px-4 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none" />
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($courses as $course)
            <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 overflow-hidden hover:shadow-md transition" wire:key="course-{{ $course->id }}">
                <div class="h-32 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                    <span class="text-3xl font-bold text-white/30">{{ $course->code }}</span>
                </div>
                <div class="p-5">
                    <div class="flex items-start justify-between mb-2">
                        <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700">{{ $course->code }}</span>
                        <span class="text-xs text-gray-400">{{ $course->credit_hours }} Credits</span>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-1">{{ $course->title }}</h3>
                    @if($course->pathway)
                        <span class="inline-flex items-center rounded-md bg-purple-50 px-2 py-0.5 text-[10px] font-medium text-purple-700 mb-1">{{ $course->pathway->name }}</span>
                    @endif
                    <p class="text-xs text-gray-500 mb-3 line-clamp-2">{{ $course->description ?? 'No description available' }}</p>

                    <div class="flex items-center gap-3 text-xs text-gray-400 mb-3">
                        <span>{{ $course->enrollments_count }} students</span>
                        <span>{{ $course->modules_count }} modules</span>
                        <span>{{ $course->materials_count }} materials</span>
                    </div>

                    @if($course->instructors->isNotEmpty())
                        <p class="text-xs text-gray-500 mb-3">
                            <span class="font-medium">Instructor:</span> {{ $course->instructors->pluck('name')->join(', ') }}
                        </p>
                    @endif

                    @if($course->studentLevel)
                        <p class="text-xs text-gray-400 mb-4">{{ $course->studentLevel->name }}</p>
                    @endif

                    @if($enrolledCourseIds->contains($course->id))
                        <span class="block w-full rounded-lg bg-gray-100 px-4 py-2 text-center text-xs font-medium text-gray-500">Already Enrolled</span>
                    @else
                        <button wire:click="enroll({{ $course->id }})" wire:confirm="{{ $course->requires_approval ? 'This course requires admin approval. Submit enrollment request?' : 'Enroll in this course?' }}"
                            class="block w-full rounded-lg bg-indigo-600 px-4 py-2 text-center text-xs font-medium text-white hover:bg-indigo-700 transition">
                            {{ $course->requires_approval ? 'Request Enrollment' : 'Enroll Now' }}
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <p class="mt-4 text-sm text-gray-400">No courses available at the moment</p>
            </div>
        @endforelse
    </div>

    {{-- Infinite Scroll Sentinel --}}
    @if($hasMore)
        <div x-intersect="$wire.loadMore()" class="mt-8 flex justify-center py-4">
            <div wire:loading.flex wire:target="loadMore" class="items-center gap-2 text-sm text-gray-400">
                <svg class="h-5 w-5 animate-spin text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                Loading more courses...
            </div>
            <div wire:loading.remove wire:target="loadMore" class="text-sm text-gray-300">
                <svg class="h-5 w-5 animate-spin text-indigo-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
            </div>
        </div>
    @elseif($courses->count() > 0)
        <p class="mt-8 text-center text-xs text-gray-400">You've reached the end</p>
    @endif
</div>
