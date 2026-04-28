<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonProgress extends Model
{
    protected $table = 'lesson_progress';
  
    protected $fillable = [
        'student_id',
        'lesson_id',
        'completed',
        'completed_at'
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
    public function user() {
        return $this->belongsTo(User::class);
    }
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
