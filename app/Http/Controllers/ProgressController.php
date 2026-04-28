<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Services\CertificateService;

class ProgressController extends Controller
{
    public function complete($lessonId)
{
    $lesson = Lesson::findOrFail($lessonId);

    LessonProgress::updateOrCreate(
        [
            'student_id' => auth()->id(),
            'lesson_id' => $lessonId
        ],
        [
            'completed' => true,
            'completed_at' => now()
        ]
    );

    app(CertificateService::class)->ensureGeneratedForCourseCompletion((int) auth()->id(), (int) $lesson->course_id);

    return back()->with('success', 'Lesson marked as completed.');
}
}
