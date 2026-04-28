@extends('layouts.layout')

@section('content')
<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">My Learning</h2>
        <a href="{{ route('courses.show') }}" class="btn btn-outline-secondary">Browse Courses</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="mb-3">Enrolled Courses</h4>

            @if($enrolledCourses->count())
                <div class="row g-3">
                    @foreach($enrolledCourses as $course)
                        @php
                            $progress = $learningProgress[$course->id] ?? [
                                'completed_lessons' => 0,
                                'total_lessons' => 0,
                                'completion_percent' => 0,
                                'completed_quizzes' => 0,
                                'total_quizzes' => 0,
                                'completed_assignments' => 0,
                                'total_assignments' => 0,
                                'final_quiz_passed' => false,
                                'course_completed' => false,
                                'certificate_available' => false,
                            ];
                        @endphp
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="mb-0">{{ $course->title }}</h5>
                                    <span class="badge bg-primary">{{ $progress['completion_percent'] }}%</span>
                                </div>
                                <p class="text-muted mb-2">Category: {{ $course->category->name ?? 'N/A' }}</p>
                                <p class="text-muted mb-3">Instructor: {{ $course->instructor->name ?? 'N/A' }}</p>

                                <div class="progress mb-3" style="height: 10px;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $progress['completion_percent'] }}%;" aria-valuenow="{{ $progress['completion_percent'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>

                                <div class="small text-muted mb-3">
                                    Lessons: {{ $progress['completed_lessons'] }}/{{ $progress['total_lessons'] }}
                                    | Quizzes: {{ $progress['completed_quizzes'] }}/{{ $progress['total_quizzes'] }}
                                    | Assignments: {{ $progress['completed_assignments'] }}/{{ $progress['total_assignments'] }}
                                </div>

                                <div class="small mb-3">
                                    Certificate qualification:
                                    @if($progress['final_quiz_passed'])
                                        <span class="badge bg-success">Eligible</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending final quiz</span>
                                    @endif
                                </div>

                                <div class="small mb-3">
                                    Certificate:
                                    @if($progress['certificate_available'])
                                        <span class="badge bg-success">Ready to Download</span>
                                    @elseif($progress['course_completed'])
                                        <span class="badge bg-info text-dark">Generating</span>
                                    @else
                                        <span class="badge bg-secondary">Locked</span>
                                    @endif
                                </div>

                                <div class="d-flex gap-2">
                                    <a href="{{ route('courses.details', $course->id) }}" class="btn btn-sm btn-info text-white">Continue</a>
                                    @if($progress['certificate_available'])
                                        <a href="{{ route('certificates.download', $course->id) }}" class="btn btn-sm btn-success">Download Certificate</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted mb-0">You have not enrolled in any course yet.</p>
            @endif
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="mb-3">Bookmarked Courses</h4>

            @if($bookmarkedCourses->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Progress</th>
                                <th width="280">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookmarkedCourses as $course)
                                @php
                                    $progress = $learningProgress[$course->id] ?? [
                                        'completion_percent' => 0,
                                        'final_quiz_passed' => false,
                                    ];
                                @endphp
                                <tr>
                                    <td>{{ $course->title }}</td>
                                    <td>{{ $course->category->name ?? 'N/A' }}</td>
                                    <td>{{ $progress['completion_percent'] }}%</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('courses.details', $course->id) }}" class="btn btn-sm btn-info text-white">View Course</a>
                                            <form action="{{ route('bookmarks.destroy', $course->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0">You have no bookmarked courses.</p>
            @endif
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <h4 class="mb-3">Recent Announcements</h4>

            @if(!empty($recentAnnouncements) && $recentAnnouncements->count())
                @foreach($recentAnnouncements as $announcement)
                    <div class="border rounded p-3 mb-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>{{ $announcement->title }}</strong>
                            <small class="text-muted">{{ optional($announcement->published_at)->format('d M Y H:i') }}</small>
                        </div>
                        <p class="mb-1 mt-2">{{ $announcement->message }}</p>
                        <small class="text-muted">
                            Course: {{ $announcement->course->title ?? 'N/A' }}
                            | By {{ $announcement->creator->name ?? 'Instructor' }}
                        </small>
                    </div>
                @endforeach
            @else
                <p class="text-muted mb-0">No announcements yet.</p>
            @endif
        </div>
    </div>
</div>
@stop
