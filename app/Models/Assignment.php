<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Course;
class Assignment extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'type',
        'requires_manual_grading',
        'max_marks',
        'due_at',
    ];

    protected $casts = [
        'due_at' => 'datetime',
        'requires_manual_grading' => 'boolean',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }
}
