<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
class EnrollmentController extends Controller
{
     public function enroll($courseId)
{       
    if (auth()->user()?->role !== 'student') {
        abort(403, 'Unauthorized Access');
    }

    Enrollment::firstOrCreate([
        'student_id' => auth()->id(),
        'course_id' => $courseId,
    ]);

    return back()->with('success','Enrolled Successfully');
}

}
