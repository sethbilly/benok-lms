<?php

namespace App\Livewire\Student;

use App\Models\CourseMaterial;
use App\Models\Enrollment;
use App\Models\MaterialProgress;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ViewMaterial extends Component
{
    public CourseMaterial $material;

    public ?MaterialProgress $progress = null;

    public function mount(CourseMaterial $material): void
    {
        $user = Auth::user();

        $isEnrolled = Enrollment::query()
            ->where('user_id', $user->id)
            ->where('course_id', $material->course_id)
            ->where('status', 'approved')
            ->exists();

        $isInstructor = $material->course->instructors()->where('users.id', $user->id)->exists();
        $isAdmin = $user->isAdmin();

        if (! $isEnrolled && ! $isInstructor && ! $isAdmin) {
            abort(403, 'You do not have access to this material.');
        }

        $this->material = $material->load('course');

        if ($isEnrolled) {
            $this->progress = MaterialProgress::query()->firstOrCreate(
                ['user_id' => $user->id, 'course_material_id' => $material->id],
                ['course_id' => $material->course_id]
            );
        }
    }

    /**
     * Receive a page-view heartbeat from the PDF viewer.
     */
    public function trackPage(int $page, int $totalPages): void
    {
        if (! $this->progress || $page < 1 || $totalPages < 1) {
            return;
        }

        $progress = $this->progress;
        $seen = collect($progress->pages_seen ?? [])->map(fn ($p) => (int) $p)->all();

        if (! in_array($page, $seen, true) && $page <= $totalPages) {
            $seen[] = $page;
        }

        $progress->pages_seen = array_values(array_unique($seen));
        $progress->total_pages = $totalPages;
        $progress->max_page_seen = max($progress->max_page_seen ?? 0, $page);
        $progress->progress_percent = (int) min(100, round((count($progress->pages_seen) / $totalPages) * 100));

        if ($progress->progress_percent >= 100 && ! $progress->completed_at) {
            $progress->completed_at = now();
        }

        $progress->save();
        $this->progress = $progress->fresh();

        $this->recomputeEnrollment();
    }

    /**
     * Receive a video-watch heartbeat.
     */
    public function trackVideo(int $secondsWatched, int $duration): void
    {
        if (! $this->progress || $duration < 1) {
            return;
        }

        $progress = $this->progress;
        $progress->video_duration_seconds = $duration;
        $progress->video_seconds_watched = max($progress->video_seconds_watched, min($secondsWatched, $duration));
        $progress->progress_percent = (int) min(100, round(($progress->video_seconds_watched / $duration) * 100));

        if ($progress->progress_percent >= 95 && ! $progress->completed_at) {
            $progress->completed_at = now();
            $progress->progress_percent = 100;
        }

        $progress->save();
        $this->progress = $progress->fresh();

        $this->recomputeEnrollment();
    }

    /**
     * Mark image/audio/other materials as fully viewed once opened.
     */
    public function markComplete(): void
    {
        if (! $this->progress) {
            return;
        }

        $progress = $this->progress;
        $progress->progress_percent = 100;
        $progress->completed_at = $progress->completed_at ?? now();
        $progress->save();

        $this->progress = $progress->fresh();
        $this->recomputeEnrollment();
    }

    private function recomputeEnrollment(): void
    {
        $user = Auth::user();

        $enrollment = Enrollment::query()
            ->where('user_id', $user->id)
            ->where('course_id', $this->material->course_id)
            ->where('status', 'approved')
            ->first();

        if (! $enrollment) {
            return;
        }

        $totalMaterials = CourseMaterial::query()
            ->where('course_id', $this->material->course_id)
            ->count();

        if ($totalMaterials === 0) {
            return;
        }

        $sumPercent = (int) MaterialProgress::query()
            ->where('user_id', $user->id)
            ->where('course_id', $this->material->course_id)
            ->sum('progress_percent');

        $enrollment->progress_percentage = (int) min(100, round($sumPercent / $totalMaterials));

        if ($enrollment->progress_percentage >= 100 && ! $enrollment->completed_at) {
            $enrollment->completed_at = now();
        }

        $enrollment->save();
    }

    public function render(): View
    {
        return view('livewire.student.view-material');
    }
}
