<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'title',
        'contentlink',
        'course_id',
        'type',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
   
    public function progress()
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function comments()
    {
        return $this->hasMany(LessonComment::class);
    }
}