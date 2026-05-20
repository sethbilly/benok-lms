<?php

namespace App\Http\Controllers;

use App\Models\CourseMaterial;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use Vish4395\LaravelFileViewer\LaravelFileViewer;

class MaterialViewController extends Controller
{
    public function show(Request $request, CourseMaterial $material): Response
    {
        $this->authorize($request, $material);

        $disk = Storage::disk('local');

        if (! $disk->exists($material->file_path)) {
            abort(404, 'File not found.');
        }

        $headers = [
            'Content-Type' => $material->file_type,
            'Content-Disposition' => 'inline; filename="'.$material->file_name.'"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
            'X-Download-Options' => 'noopen',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Referrer-Policy' => 'same-origin',
            'Content-Security-Policy' => "default-src 'self'; frame-ancestors 'self'",
        ];

        return response()->file($disk->path($material->file_path), $headers);
    }

    public function preview(Request $request, CourseMaterial $material): mixed
    {
        $this->authorize($request, $material);

        $disk = Storage::disk('local');

        if (! $disk->exists($material->file_path)) {
            abort(404, 'File not found.');
        }

        $fileUrl = route('materials.view', [$material, 'filename' => $material->file_name]);

        return LaravelFileViewer::show(
            $material->file_name,
            $material->file_path,
            $fileUrl,
            'local',
            [
                ['label' => 'Title', 'value' => $material->title],
                ['label' => 'Type', 'value' => $material->file_type],
            ]
        );
    }

    private function authorize(Request $request, CourseMaterial $material): void
    {
        $user = $request->user();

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
    }
}
