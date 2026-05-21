<div
    @contextmenu.prevent
    @keydown.window.prevent.ctrl.s
    @keydown.window.prevent.meta.s
    @keydown.window.prevent.ctrl.p
    @keydown.window.prevent.meta.p
    @keydown.window.prevent.ctrl.shift.s
    @keydown.window.prevent.meta.shift.s
    class="select-none"
    style="-webkit-user-select: none; -moz-user-select: none; -ms-user-select: none; user-select: none;"
>
    <div class="mb-4 flex items-center justify-between">
        <div class="min-w-0">
            <p class="text-xs font-medium text-brand-600">{{ $material->course->code }} &middot; {{ $material->course->title }}</p>
            <h2 class="mt-1 text-xl font-bold text-gray-900 truncate">{{ $material->title }}</h2>
            <p class="text-xs text-gray-500">{{ $material->file_name }} @if($material->file_size) &middot; {{ number_format($material->file_size / 1024, 1) }} KB @endif</p>
            @if($material->description)
                <p class="mt-2 text-sm text-gray-600">{{ $material->description }}</p>
            @endif
            <p class="mt-2 text-xs text-amber-700 bg-amber-50 border border-amber-200 inline-block rounded px-2 py-0.5">View only — downloading, printing, copying, and screen capture are prohibited.</p>
        </div>
        <a href="{{ route('student.my-courses') }}" class="ml-4 shrink-0 inline-flex items-center gap-1 rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to My Courses
        </a>
    </div>

    @if($progress)
        <div class="mb-4 rounded-lg bg-white shadow-sm ring-1 ring-gray-900/5 px-4 py-3">
            <div class="flex items-center justify-between text-xs text-gray-600 mb-2">
                <span class="font-medium text-gray-800">Your progress</span>
                <span>
                    @if(str_contains($material->file_type, 'pdf') && $progress->total_pages)
                        {{ count($progress->pages_seen ?? []) }} / {{ $progress->total_pages }} pages read
                    @elseif(str_contains($material->file_type, 'video') && $progress->video_duration_seconds)
                        {{ gmdate('i:s', (int) $progress->video_seconds_watched) }} / {{ gmdate('i:s', (int) $progress->video_duration_seconds) }} watched
                    @endif
                    &middot; {{ $progress->progress_percent }}%
                </span>
            </div>
            <div class="h-2 w-full rounded-full bg-gray-200 overflow-hidden">
                <div class="h-full bg-brand-600 transition-all" style="width: {{ $progress->progress_percent }}%"></div>
            </div>
        </div>
    @endif

    <div class="relative rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 overflow-hidden">
        <div class="bg-gray-100 relative">
            @if(str_contains($material->file_type, 'pdf'))
                <div
                    wire:ignore
                    x-data
                    x-init="window.initPdfViewer($el, '{{ route('materials.view', $material) }}', (page, total) => $wire.trackPage(page, total))"
                    class="w-full"
                    style="height: 80vh;"
                ></div>
            @elseif(str_contains($material->file_type, 'image'))
                <div class="flex items-center justify-center p-6" style="min-height: 60vh;" x-data x-init="$wire.markComplete()">
                    <img src="{{ route('materials.view', $material) }}" alt="{{ $material->title }}" draggable="false" oncontextmenu="return false;" class="max-w-full max-h-[80vh] rounded-lg shadow-sm object-contain pointer-events-none" />
                </div>
            @elseif(str_contains($material->file_type, 'video'))
                <div class="p-4"
                    x-data="{ lastReport: 0 }"
                >
                    <video
                        controls
                        controlslist="nodownload noremoteplayback noplaybackrate"
                        disablepictureinpicture
                        disableremoteplayback
                        oncontextmenu="return false;"
                        class="w-full rounded-lg"
                        style="max-height: 80vh;"
                        @timeupdate="
                            const el = $event.target;
                            if (!el.duration || isNaN(el.duration)) return;
                            const t = Math.floor(el.currentTime);
                            if (t - lastReport >= 5 || (el.duration - el.currentTime) < 1) {
                                lastReport = t;
                                $wire.trackVideo(t, Math.floor(el.duration));
                            }
                        "
                        @ended="$wire.trackVideo(Math.floor($event.target.duration), Math.floor($event.target.duration))"
                    >
                        <source src="{{ route('materials.view', $material) }}" type="{{ $material->file_type }}">
                        Your browser does not support video playback.
                    </video>
                </div>
            @elseif(str_contains($material->file_type, 'audio'))
                <div class="flex items-center justify-center p-12"
                    x-data="{ lastReport: 0 }"
                >
                    <audio
                        controls
                        controlslist="nodownload noremoteplayback"
                        disableremoteplayback
                        oncontextmenu="return false;"
                        class="w-full max-w-xl"
                        @timeupdate="
                            const el = $event.target;
                            if (!el.duration || isNaN(el.duration)) return;
                            const t = Math.floor(el.currentTime);
                            if (t - lastReport >= 5 || (el.duration - el.currentTime) < 1) {
                                lastReport = t;
                                $wire.trackVideo(t, Math.floor(el.duration));
                            }
                        "
                    >
                        <source src="{{ route('materials.view', $material) }}" type="{{ $material->file_type }}">
                        Your browser does not support audio playback.
                    </audio>
                </div>
            @else
                <div x-data x-init="$wire.markComplete()">
                    <iframe src="{{ route('materials.preview', $material) }}" class="w-full border-0" style="height: 80vh;"></iframe>
                </div>
            @endif
        </div>
    </div>
</div>
