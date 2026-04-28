<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
		'role',
		'status',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
   public function lessonProgress() {
        return $this->hasMany(LessonProgress::class);
    }
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
	// app/Models/User.php
public function courses()
{
    return $this->belongsToMany(\App\Models\Course::class)->withTimestamps();
}

public function bookmarks()
{
    return $this->hasMany(Bookmark::class);
}

public function bookmarkedCourses()
{
    return $this->belongsToMany(Course::class, 'bookmarks', 'user_id', 'course_id')->withTimestamps();
}

public function quizAttempts()
{
    return $this->hasMany(QuizAttempt::class, 'student_id');
}

public function assignmentSubmissions()
{
    return $this->hasMany(AssignmentSubmission::class, 'student_id');
}

public function forumTopics()
{
    return $this->hasMany(ForumTopic::class);
}

public function forumReplies()
{
    return $this->hasMany(ForumReply::class);
}

public function lessonComments()
{
    return $this->hasMany(LessonComment::class);
}

public function announcements()
{
    return $this->hasMany(Announcement::class, 'created_by');
}

public function certificates()
{
    return $this->hasMany(Certificate::class, 'student_id');
}
}
