<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class CertificateService
{
    public function ensureGeneratedForCourseCompletion(int $studentId, int $courseId): ?Certificate
    {
        $enrollment = Enrollment::where('student_id', $studentId)
            ->where('course_id', $courseId)
            ->first();

        if (!$enrollment || !$enrollment->certificateEligible()) {
            return null;
        }

        $totalLessons = Lesson::where('course_id', $courseId)->count();

        $completedLessons = LessonProgress::join('lessons', 'lessons.id', '=', 'lesson_progress.lesson_id')
            ->where('lesson_progress.student_id', $studentId)
            ->where('lesson_progress.completed', true)
            ->where('lessons.course_id', $courseId)
            ->count();

        $allLessonsCompleted = $totalLessons === 0 || $completedLessons >= $totalLessons;

        if (!$allLessonsCompleted) {
            return null;
        }

        $certificate = Certificate::firstOrCreate(
            [
                'student_id' => $studentId,
                'course_id' => $courseId,
            ],
            [
                'certificate_no' => $this->generateCertificateNo($studentId, $courseId),
                'issued_at' => now(),
            ]
        );

        if (!$certificate->issued_at) {
            $certificate->issued_at = now();
        }

        $student = User::find($studentId);
        $course = Course::find($courseId);

        if (!$student || !$course) {
            return null;
        }

        $filePath = 'certificates/certificate-' . $studentId . '-' . $courseId . '.html';

        $certificateHtml = view('certificates.template', [
            'certificate' => $certificate,
            'student' => $student,
            'course' => $course,
        ])->render();

        Storage::disk('public')->put($filePath, $certificateHtml);

        $certificate->file_path = $filePath;
        $certificate->save();

        return $certificate;
    }

    private function generateCertificateNo(int $studentId, int $courseId): string
    {
        return 'CERT-' . now()->format('Ymd') . '-' . $courseId . '-' . $studentId . '-' . strtoupper(substr(md5((string) microtime(true)), 0, 6));
    }
}
