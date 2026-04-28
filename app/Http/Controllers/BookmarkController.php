<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;

class BookmarkController extends Controller
{
    public function store($courseId)
    {
        Bookmark::firstOrCreate([
            'user_id' => auth()->id(),
            'course_id' => $courseId,
        ]);

        return back()->with('success', 'Course bookmarked successfully.');
    }

    public function destroy($courseId)
    {
        Bookmark::where('user_id', auth()->id())
            ->where('course_id', $courseId)
            ->delete();

        return back()->with('success', 'Bookmark removed successfully.');
    }
}
