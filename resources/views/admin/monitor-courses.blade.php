@extends('layouts.layout')

@section('content')
<div class="container mt-4 mb-5">
    <h2 class="mb-4">Admin Course Monitoring & Content Moderation</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3">Courses Overview</h5>
            @if($courses->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Course</th>
                                <th>Instructor</th>
                                <th>Enrollments</th>
                                <th>Lessons</th>
                                <th>Forum Topics</th>
                                <th>Announcements</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courses as $course)
                                <tr>
                                    <td>{{ $course->id }}</td>
                                    <td>{{ $course->title }}</td>
                                    <td>{{ $course->instructor->name ?? 'N/A' }}</td>
                                    <td>{{ $course->enrollments_count }}</td>
                                    <td>{{ $course->lessons_count }}</td>
                                    <td>{{ $course->forum_topics_count }}</td>
                                    <td>{{ $course->announcements_count }}</td>
                                    <td>
                                        <form action="{{ route('admin.courses.delete', $course->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Remove this course and all related content?')">Remove Course</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0">No course records available.</p>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="mb-3">Recent Forum Topics</h5>
                    @forelse($recentTopics as $topic)
                        <div class="border rounded p-2 mb-2">
                            <div class="small mb-1"><strong>{{ $topic->title }}</strong> in {{ $topic->course->title ?? 'N/A' }}</div>
                            <form action="{{ route('admin.forum-topics.delete', $topic->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No forum topics found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="mb-3">Recent Forum Replies</h5>
                    @forelse($recentReplies as $reply)
                        <div class="border rounded p-2 mb-2">
                            <div class="small mb-1">Reply in {{ $reply->topic->course->title ?? 'N/A' }}</div>
                            <form action="{{ route('admin.forum-replies.delete', $reply->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No forum replies found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="mb-3">Recent Lesson Comments</h5>
                    @forelse($recentComments as $comment)
                        <div class="border rounded p-2 mb-2">
                            <div class="small mb-1">Comment on {{ $comment->lesson->course->title ?? 'N/A' }}</div>
                            <form action="{{ route('admin.lesson-comments.delete', $comment->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No lesson comments found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="mb-3">Recent Announcements</h5>
                    @forelse($recentAnnouncements as $announcement)
                        <div class="border rounded p-2 mb-2">
                            <div class="small mb-1">{{ $announcement->title }} ({{ $announcement->course->title ?? 'N/A' }})</div>
                            <form action="{{ route('admin.announcements.delete', $announcement->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No announcements found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="mb-3">Recent Quizzes</h5>
                    @forelse($recentQuizzes as $quiz)
                        <div class="border rounded p-2 mb-2">
                            <div class="small mb-1">{{ $quiz->title }} ({{ $quiz->course->title ?? 'N/A' }})</div>
                            <form action="{{ route('admin.quizzes.delete', $quiz->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No quizzes found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="mb-3">Recent Assignments</h5>
                    @forelse($recentAssignments as $assignment)
                        <div class="border rounded p-2 mb-2">
                            <div class="small mb-1">{{ $assignment->title }} ({{ $assignment->course->title ?? 'N/A' }})</div>
                            <form action="{{ route('admin.assignments.delete', $assignment->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No assignments found.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@stop
