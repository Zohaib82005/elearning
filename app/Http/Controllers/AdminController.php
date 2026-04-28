<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\ForumReply;
use App\Models\ForumTopic;
use App\Models\LessonComment;
use App\Models\Quiz;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $activeUsers = User::whereIn('status', ['1', 'verified'])->count();
        $totalCourses = Course::count();
        $totalEnrollments = Enrollment::count();
        $enrolledStudents = Enrollment::distinct('student_id')->count('student_id');
        $newUsersThisMonth = User::where('created_at', '>=', now()->startOfMonth())->count();
        $newEnrollmentsThisMonth = Enrollment::where('created_at', '>=', now()->startOfMonth())->count();

        $recentCourses = Course::with(['instructor'])
            ->latest('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'activeUsers',
            'totalCourses',
            'totalEnrollments',
            'enrolledStudents',
            'newUsersThisMonth',
            'newEnrollmentsThisMonth',
            'recentCourses'
        ));
    }

    public function getallusers()
    {
        $users = User::where('id', '!=', 1)->get();

        return view('showusers', compact('users'));
    }

    public function approve($id)
    {
        $user = User::findOrFail($id);

        if ($this->isApproved($user)) {
            $user->status = $this->usesNumericStatus($user) ? 0 : 'blocked';
        } else {
            $user->status = $this->usesNumericStatus($user) ? 1 : 'verified';
        }

        $user->save();

        return back()->with('success', 'User status updated.');
    }

    public function reject($id)
    {
        $user = User::findOrFail($id);

        if ($this->isApproved($user)) {
            $user->status = $this->usesNumericStatus($user) ? 0 : 'blocked';
            $user->save();
        }

        return back()->with('success', 'User rejected successfully.');
    }

    public function monitorCourses()
    {
        $courses = Course::with('instructor')
            ->withCount(['enrollments', 'lessons', 'forumTopics', 'announcements'])
            ->latest('id')
            ->get();

        $recentTopics = ForumTopic::with(['course', 'user'])->latest('id')->limit(10)->get();
        $recentReplies = ForumReply::with(['topic.course', 'user'])->latest('id')->limit(10)->get();
        $recentComments = LessonComment::with(['lesson.course', 'user'])->latest('id')->limit(10)->get();
        $recentAnnouncements = Announcement::with(['course', 'creator'])->latest('id')->limit(10)->get();
        $recentQuizzes = Quiz::with('course')->latest('id')->limit(10)->get();
        $recentAssignments = Assignment::with('course')->latest('id')->limit(10)->get();

        return view('admin.monitor-courses', compact(
            'courses',
            'recentTopics',
            'recentReplies',
            'recentComments',
            'recentAnnouncements',
            'recentQuizzes',
            'recentAssignments'
        ));
    }

    public function deleteCourse(Course $course)
    {
        $course->delete();

        return back()->with('success', 'Course removed successfully.');
    }

    public function deleteForumTopic(ForumTopic $topic)
    {
        $topic->delete();

        return back()->with('success', 'Forum topic removed successfully.');
    }

    public function deleteForumReply(ForumReply $reply)
    {
        $reply->delete();

        return back()->with('success', 'Forum reply removed successfully.');
    }

    public function deleteLessonComment(LessonComment $comment)
    {
        $comment->delete();

        return back()->with('success', 'Lesson comment removed successfully.');
    }

    public function deleteAnnouncement(Announcement $announcement)
    {
        $announcement->delete();

        return back()->with('success', 'Announcement removed successfully.');
    }

    public function deleteQuiz(Quiz $quiz)
    {
        $quiz->delete();

        return back()->with('success', 'Quiz removed successfully.');
    }

    public function deleteAssignment(Assignment $assignment)
    {
        $assignment->delete();

        return back()->with('success', 'Assignment removed successfully.');
    }

    private function isApproved(User $user): bool
    {
        return in_array((string) $user->status, ['1', 'verified'], true);
    }

    private function usesNumericStatus(User $user): bool
    {
        return in_array((string) $user->status, ['0', '1'], true);
    }
}
