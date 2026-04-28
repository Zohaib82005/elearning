<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Services\CertificateService;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function create($courseId)
    {
        $this->authorizeInstructor();

        return view('assignments.create', compact('courseId'));
    }

    public function store(Request $request, $courseId)
    {
        $this->authorizeInstructor();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'type' => ['required', 'in:practice,graded'],
            'max_marks' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'due_at' => ['nullable', 'date'],
        ]);

        Assignment::create([
            'course_id' => $courseId,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'type' => $validated['type'],
            'requires_manual_grading' => $validated['type'] === 'graded',
            'max_marks' => $validated['type'] === 'graded' ? ($validated['max_marks'] ?? 100) : null,
            'due_at' => $validated['due_at'] ?? null,
        ]);

        return redirect()->route('courses.details', $courseId)->with('success', 'Assignment created successfully.');
    }

    public function show(Assignment $assignment)
    {
        $assignment->load('course');

        $submission = null;
        if (auth()->check() && auth()->user()->role === 'student') {
            $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
                ->where('student_id', auth()->id())
                ->first();
        }

        return view('assignments.show', compact('assignment', 'submission'));
    }

    public function submit(Request $request, Assignment $assignment)
    {
        $this->authorizeStudent();

        $validated = $request->validate([
            'submission_text' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip,txt,py,cpp,java', 'max:51200'],
        ]);

        if (!$request->filled('submission_text') && !$request->hasFile('file')) {
            return back()->withErrors(['submission_text' => 'Provide text or upload a file before submitting.']);
        }

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('assignment_submissions', 'public');
        }

        AssignmentSubmission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'student_id' => auth()->id(),
            ],
            [
                'submission_text' => $validated['submission_text'] ?? null,
                'file_path' => $filePath,
                'status' => 'submitted',
                'submitted_at' => now(),
            ]
        );

        app(CertificateService::class)->ensureGeneratedForCourseCompletion((int) auth()->id(), (int) $assignment->course_id);

        return back()->with('success', 'Assignment submitted successfully.');
    }

    public function submissions(Assignment $assignment)
    {
        $this->authorizeInstructor();

        $assignment->load('course');
        $submissions = $assignment->submissions()->with('student')->latest('submitted_at')->get();

        return view('assignments.submissions', compact('assignment', 'submissions'));
    }

    public function grade(Request $request, AssignmentSubmission $submission)
    {
        $this->authorizeInstructor();

        $validated = $request->validate([
            'marks' => ['nullable', 'integer', 'min:0'],
            'instructor_feedback' => ['required', 'string'],
        ]);

        $maxMarks = (int) ($submission->assignment->max_marks ?? 0);
        if ($maxMarks > 0 && isset($validated['marks']) && (int) $validated['marks'] > $maxMarks) {
            return back()->withErrors(['marks' => 'Marks cannot be greater than assignment max marks.']);
        }

        $submission->update([
            'marks' => $validated['marks'] ?? null,
            'instructor_feedback' => $validated['instructor_feedback'],
            'status' => 'graded',
            'graded_at' => now(),
        ]);

        return back()->with('success', 'Submission graded successfully.');
    }

    private function authorizeInstructor(): void
    {
        if (!in_array(auth()->user()?->role, ['admin', 'instructor', 'teacher'], true)) {
            abort(403, 'Unauthorized Access');
        }
    }

    private function authorizeStudent(): void
    {
        if (auth()->user()?->role !== 'student') {
            abort(403, 'Unauthorized Access');
        }
    }
}
