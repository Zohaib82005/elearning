<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Course;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function create($courseId)
    {
        $this->authorizeInstructor();

        $course = Course::findOrFail($courseId);

        return view('announcements.create', compact('course'));
    }

    public function store(Request $request, $courseId)
    {
        $this->authorizeInstructor();

        $course = Course::findOrFail($courseId);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        Announcement::create([
            'course_id' => $course->id,
            'created_by' => auth()->id(),
            'title' => $validated['title'],
            'message' => $validated['message'],
            'published_at' => now(),
        ]);

        return redirect()->route('courses.details', $course->id)->with('success', 'Announcement sent to enrolled students.');
    }

    private function authorizeInstructor(): void
    {
        if (!in_array(auth()->user()?->role, ['admin', 'instructor', 'teacher'], true)) {
            abort(403, 'Unauthorized Access');
        }
    }
}
