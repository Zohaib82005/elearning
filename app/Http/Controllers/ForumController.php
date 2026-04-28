<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\ForumReply;
use App\Models\ForumTopic;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    public function index($courseId)
    {
        $course = Course::findOrFail($courseId);
        $this->authorizeCourseAccess($course);

        $topics = ForumTopic::where('course_id', $course->id)
            ->with(['user', 'replies'])
            ->latest('id')
            ->get();

        return view('forums.index', compact('course', 'topics'));
    }

    public function storeTopic(Request $request, $courseId)
    {
        $course = Course::findOrFail($courseId);
        $this->authorizeCourseAccess($course);
        $this->authorizeDiscussionWrite();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        ForumTopic::create([
            'course_id' => $course->id,
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Discussion topic posted successfully.');
    }

    public function show($topicId)
    {
        $topic = ForumTopic::with(['course', 'user', 'replies.user'])->findOrFail($topicId);
        $this->authorizeCourseAccess($topic->course);

        return view('forums.show', compact('topic'));
    }

    public function storeReply(Request $request, $topicId)
    {
        $topic = ForumTopic::with('course')->findOrFail($topicId);
        $this->authorizeCourseAccess($topic->course);
        $this->authorizeDiscussionWrite();

        $validated = $request->validate([
            'body' => ['required', 'string'],
        ]);

        ForumReply::create([
            'topic_id' => $topic->id,
            'user_id' => auth()->id(),
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Reply posted successfully.');
    }

    private function authorizeCourseAccess(Course $course): void
    {
        $role = auth()->user()?->role;

        if (in_array($role, ['admin', 'instructor', 'teacher'], true)) {
            return;
        }

        if ($role === 'student') {
            $enrolled = Enrollment::where('student_id', auth()->id())
                ->where('course_id', $course->id)
                ->exists();

            if ($enrolled) {
                return;
            }
        }

        abort(403, 'Unauthorized Access');
    }

    private function authorizeDiscussionWrite(): void
    {
        if (auth()->user()?->role === 'admin') {
            abort(403, 'Admin can monitor and moderate discussions but cannot post in forum threads.');
        }
    }
}
