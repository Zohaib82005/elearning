<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'final_quiz_passed',
        // 'enrolled_at'
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function certificateEligible(): bool
    {
        return (bool) $this->final_quiz_passed;
    }

    public function certificate()
    {
        return $this->hasOne(Certificate::class, 'course_id', 'course_id')
            ->whereColumn('certificates.student_id', 'enrollments.student_id');
    }
}
