<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    public function create(Course $course)
    {
        $this->authorizeLessonManage($course);

        return view('lessons.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $this->authorizeLessonManage($course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:video,pdf,presentation'],
            'contentlink' => ['required', 'file', 'mimes:mp4,mov,avi,pdf,ppt,pptx', 'max:51200'],
        ]);

        $filePath = $request->file('contentlink')->store('lessons', 'public');
        $validated['contentlink'] = $filePath;

        $course->lessons()->create($validated);

        return redirect()->route('courses.show')->with('success', 'Lesson added successfully.');
    }

    public function edit(Course $course, Lesson $lesson)
    {
        $this->authorizeLessonManage($course, $lesson);

        return view('lessons.edit', compact('course', 'lesson'));
    }

    public function update(Request $request, Course $course, Lesson $lesson)
    {
        $this->authorizeLessonManage($course, $lesson);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:video,pdf,presentation'],
            'contentlink' => ['nullable', 'file', 'mimes:mp4,mov,avi,pdf,ppt,pptx', 'max:51200'],
        ]);

        if ($request->hasFile('contentlink')) {
            if ($lesson->contentlink && Storage::disk('public')->exists($lesson->contentlink)) {
                Storage::disk('public')->delete($lesson->contentlink);
            }

            $validated['contentlink'] = $request->file('contentlink')->store('lessons', 'public');
        } else {
            unset($validated['contentlink']);
        }

        $lesson->update($validated);

        return redirect()->route('courses.details', $course->id)->with('success', 'Lesson updated successfully.');
    }

    private function authorizeLessonManage(Course $course, ?Lesson $lesson = null): void
    {
        $role = auth()->user()?->role;

        if (!in_array($role, ['admin', 'instructor', 'teacher'], true)) {
            abort(403, 'Unauthorized Access');
        }

        if ($lesson && (int) $lesson->course_id !== (int) $course->id) {
            abort(404, 'Lesson not found for this course.');
        }
    }
}
