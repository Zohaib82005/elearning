<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'uploaded_by',
        'category_id',
        'title',
        'description',
        'difficulty',
        'thumbnail',
        'tags',
        'clo',
        
    ];

    public function instructor()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    public function materials()
    {
        return $this->hasMany(Material::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
	public function students()
{
    return $this->belongsToMany(\App\Models\User::class)->withTimestamps();
}

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function forumTopics()
    {
        return $this->hasMany(ForumTopic::class);
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
}