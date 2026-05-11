<div>
    <div class="mb-4 flex items-center justify-between">
        <div class="min-w-0">
            <p class="text-xs font-medium text-indigo-600">{{ $material->course->code }} &middot; {{ $material->course->title }}</p>
            <h2 class="mt-1 text-xl font-bold text-gray-900 truncate">{{ $material->title }}</h2>
            <p class="text-xs text-gray-500">{{ $material->file_name }} @if($material->file_size) &middot; {{ number_format($material->file_size / 1024, 1) }} KB @endif</p>
            @if($material->description)
                <p class="mt-2 text-sm text-gray-600">{{ $material->description }}</p>
            @endif
        </div>
        <a href="{{ route('student.my-courses') }}" class="ml-4 shrink-0 inline-flex items-center gap-1 rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to My Courses
        </a>
    </div>

    <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 overflow-hidden">
        <div class="bg-gray-100">
            @if(str_contains($material->file_type, 'pdf'))
                <iframe src="{{ route('materials.view', $material) }}" class="w-full border-0" style="height: 80vh;"></iframe>
            @elseif(str_contains($material->file_type, 'image'))
                <div class="flex items-center justify-center p-6" style="min-height: 60vh;">
                    <img src="{{ route('materials.view', $material) }}" alt="{{ $material->title }}" class="max-w-full max-h-[80vh] rounded-lg shadow-sm object-contain" />
                </div>
            @elseif(str_contains($material->file_type, 'video'))
                <div class="p-4">
                    <video controls controlslist="nodownload" disablepictureinpicture class="w-full rounded-lg" style="max-height: 80vh;">
                        <source src="{{ route('materials.view', $material) }}" type="{{ $material->file_type }}">
                        Your browser does not support video playback.
                    </video>
                </div>
            @elseif(str_contains($material->file_type, 'audio'))
                <div class="flex items-center justify-center p-12">
                    <audio controls controlslist="nodownload" class="w-full max-w-xl">
                        <source src="{{ route('materials.view', $material) }}" type="{{ $material->file_type }}">
                        Your browser does not support audio playback.
                    </audio>
                </div>
            @else
                <iframe src="{{ route('materials.preview', $material) }}" class="w-full border-0" style="height: 80vh;"></iframe>
            @endif
        </div>
    </div>
</div>
