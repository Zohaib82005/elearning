<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Enrollment;
use App\Services\CertificateService;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function download($courseId, CertificateService $certificateService)
    {
        if (auth()->user()?->role !== 'student') {
            abort(403, 'Unauthorized Access');
        }

        $enrolled = Enrollment::where('student_id', auth()->id())
            ->where('course_id', $courseId)
            ->exists();

        if (!$enrolled) {
            abort(403, 'You are not enrolled in this course.');
        }

        $certificate = $certificateService->ensureGeneratedForCourseCompletion((int) auth()->id(), (int) $courseId);

        if (!$certificate) {
            return back()->withErrors(['certificate' => 'Certificate is not available until course completion.']);
        }

        $certificate = Certificate::where('student_id', auth()->id())
            ->where('course_id', $courseId)
            ->first();

        if (!$certificate || !$certificate->file_path || !Storage::disk('public')->exists($certificate->file_path)) {
            return back()->withErrors(['certificate' => 'Certificate file is not available. Try again.']);
        }

        return response()->download(
            storage_path('app/public/' . $certificate->file_path),
            'certificate-' . $courseId . '.html',
            ['Content-Type' => 'text/html']
        );
    }
}
