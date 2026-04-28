<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonComment;
use Illuminate\Http\Request;

class LessonCommentController extends Controller
{
    public function index($lessonId)
    {
        $lesson = Lesson::with('course')->findOrFail($lessonId);
        $this->authorizeAccess($lesson->course_id);

        $comments = LessonComment::where('lesson_id', $lesson->id)
            ->with('user')
            ->latest('id')
            ->get();

        return view('lessons.comments', compact('lesson', 'comments'));
    }

    public function store(Request $request, $lessonId)
    {
        $lesson = Lesson::findOrFail($lessonId);
        $this->authorizeAccess($lesson->course_id);
        $this->authorizeCommentWrite();

        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
        ]);

        LessonComment::create([
            'lesson_id' => $lesson->id,
            'user_id' => auth()->id(),
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Comment posted successfully.');
    }

    private function authorizeAccess(int $courseId): void
    {
        $role = auth()->user()?->role;

        if (in_array($role, ['admin', 'instructor', 'teacher'], true)) {
            return;
        }

        if ($role === 'student') {
            $enrolled = Enrollment::where('student_id', auth()->id())
                ->where('course_id', $courseId)
                ->exists();

            if ($enrolled) {
                return;
            }
        }

        abort(403, 'Unauthorized Access');
    }

    private function authorizeCommentWrite(): void
    {
        if (auth()->user()?->role === 'admin') {
            abort(403, 'Admin can monitor and moderate comments but cannot post lecture comments.');
        }
    }
}
