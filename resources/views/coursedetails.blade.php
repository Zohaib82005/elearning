@extends('layouts.layout')

@section('content')
<div class="container mt-4">
    @php
        $canManageCourse = auth()->check() && in_array(auth()->user()->role, ['instructor', 'teacher']);
        $isStudent = auth()->check() && auth()->user()->role === 'student';
    @endphp

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($isStudent && !empty($course->quizzes->where('is_final', true)->first()))
        @if(!empty($finalQuizPassed) && $finalQuizPassed)
            <div class="alert alert-success">
                Final test passed. You are eligible for certificate generation for this course.
            </div>
        @else
            <div class="alert alert-warning">
                Pass the final quiz/test to qualify for certificate generation.
            </div>
        @endif
    @endif

    @if($isStudent && $isEnrolled)
        <div class="card shadow-sm mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1">Course Completion Certificate</h5>
                    @if(!empty($courseCompleted) && $courseCompleted)
                        <p class="text-success mb-0">Course completed. Certificate is automatically generated.</p>
                    @else
                        <p class="text-muted mb-0">Complete all lessons and pass the final quiz to unlock your certificate.</p>
                    @endif
                </div>
                <div>
                    @if(!empty($certificate) && $certificate)
                        <a href="{{ route('certificates.download', $course->id) }}" class="btn btn-success">Download Certificate</a>
                    @else
                        <button class="btn btn-outline-secondary" disabled>Not Available</button>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Course Details</h2>
        <div class="d-flex gap-2">
            @if($canManageCourse)
                <a href="{{ url('course/edit', $course->id) }}" class="btn btn-primary">Edit Course</a>
            @endif
            @if($isEnrolled)
                <a href="{{ route('forums.index', $course->id) }}" class="btn btn-outline-dark">Course Forum</a>
            @endif
            @if($isStudent)
                @if(!empty($isBookmarked) && $isBookmarked)
                    <form action="{{ route('bookmarks.destroy', $course->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            Remove Bookmark
                        </button>
                    </form>
                @else
                    <form action="{{ route('bookmarks.store', $course->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary">
                            Bookmark Course
                        </button>
                    </form>
                @endif
            @endif
            <a href="{{ route('courses.show') }}" class="btn btn-outline-secondary">Back to Courses</a>
        </div>
    </div>

    @if($isEnrolled)
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Announcements</h5>
                    @if($canManageCourse)
                        <a href="{{ route('announcements.create', $course->id) }}" class="btn btn-sm btn-success">New Announcement</a>
                    @endif
                </div>

                @if($course->announcements->count())
                    @foreach($course->announcements->sortByDesc('published_at')->take(5) as $announcement)
                        <div class="border rounded p-3 mb-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong>{{ $announcement->title }}</strong>
                                <small class="text-muted">{{ optional($announcement->published_at)->format('d M Y H:i') }}</small>
                            </div>
                            <p class="mb-1 mt-2">{{ $announcement->message }}</p>
                            <small class="text-muted">By {{ $announcement->creator->name ?? 'Instructor' }}</small>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted mb-0">No announcements yet.</p>
                @endif
            </div>
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-4">
                    @if($course->thumbnail)
                        @php
                            $ext = strtolower(pathinfo($course->thumbnail, PATHINFO_EXTENSION));
                            $videoType = match($ext) {
                                'mp4' => 'video/mp4',
                                'mov' => 'video/quicktime',
                                'avi' => 'video/x-msvideo',
                                default => 'video/mp4'
                            };
                        @endphp

                        @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                            <img src="{{ asset('storage/' . $course->thumbnail) }}" class="img-fluid rounded" alt="course thumbnail">
                        @elseif(in_array($ext, ['mp4', 'mov', 'avi']))
                            <video class="w-100 rounded" controls>
                                <source src="{{ asset('storage/' . $course->thumbnail) }}" type="{{ $videoType }}">
                                Your browser does not support the video tag.
                            </video>
                        @elseif($ext === 'pdf')
                            <a href="{{ asset('storage/' . $course->thumbnail) }}" target="_blank" class="btn btn-outline-primary">Open Course File</a>
                        @endif
                    @else
                        <div class="text-muted">No thumbnail uploaded.</div>
                    @endif
                </div>

                <div class="col-md-8">
                    <h3>{{ $course->title }}</h3>
                    <p class="text-muted mb-2">Category: {{ $course->category->name ?? 'N/A' }}</p>
                    <p class="text-muted mb-2">Difficulty: {{ ucfirst($course->difficulty) }}</p>
                    <p class="text-muted mb-2">Uploaded by: {{ $course->instructor->name ?? 'N/A' }}</p>
                    <p class="text-muted mb-2">Tags: {{ $course->tags ?: 'N/A' }}</p>
                    <p class="text-muted mb-0">Learning Outcomes: {{ $course->clo ?: 'N/A' }}</p>
                </div>
            </div>

            <hr>

            <h5>Description</h5>
            <p class="mb-0">{{ $course->description }}</p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Lessons</h5>

            @if($course->lessons->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Content</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($course->lessons as $lesson)
                                <tr>
                                    <td>{{ $lesson->id }}</td>
                                    <td>{{ $lesson->title }}</td>
                                    <td>{{ ucfirst($lesson->type) }}</td>
                                    <td>
                                        <a href="{{ asset('storage/' . $lesson->contentlink) }}" target="_blank" class="btn btn-sm btn-primary">
                                            Open File
                                        </a>
                                    </td>
                                    <td>
                                        @if($canManageCourse)
                                            <div class="d-flex gap-2">
                                                <a href="{{ url('courses/' . $course->id . '/lessons/' . $lesson->id . '/edit') }}" class="btn btn-sm btn-warning text-white">
                                                    Edit Lesson
                                                </a>
                                                <a href="{{ route('lessons.comments.index', $lesson->id) }}" class="btn btn-sm btn-outline-secondary">Comments</a>
                                            </div>
                                        @elseif($isStudent)
                                            <div class="d-flex gap-2">
                                                @if(in_array($lesson->id, $completedLessonIds ?? []))
                                                    <button class="btn btn-sm btn-success" disabled>Completed</button>
                                                @else
                                                    <form action="{{ url('lesson/complete', $lesson->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-success">Mark Completed</button>
                                                    </form>
                                                @endif
                                                <a href="{{ route('lessons.comments.index', $lesson->id) }}" class="btn btn-sm btn-outline-secondary">Discuss</a>
                                            </div>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0">No lessons added yet.</p>
            @endif
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Quizzes</h5>
                @if($canManageCourse)
                    <a href="{{ route('quizzes.create', $course->id) }}" class="btn btn-sm btn-success">Create Quiz</a>
                @endif
            </div>

            @if($course->quizzes->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Final Test</th>
                                <th>Pass Mark</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($course->quizzes as $quiz)
                                @php
                                    $attempt = $latestAttempts[$quiz->id] ?? null;
                                @endphp
                                <tr>
                                    <td>{{ $quiz->title }}</td>
                                    <td>{{ strtoupper(str_replace('_', ' ', $quiz->type)) }}</td>
                                    <td>{{ $quiz->is_final ? 'Yes' : 'No' }}</td>
                                    <td>{{ $quiz->pass_mark }}%</td>
                                    <td>
                                        <a href="{{ route('quizzes.show', $quiz->id) }}" class="btn btn-sm btn-primary">
                                            {{ $isStudent ? 'Attempt Quiz' : 'View Quiz' }}
                                        </a>
                                        @if($isStudent && $attempt)
                                            <a href="{{ route('quizzes.results', $attempt->id) }}" class="btn btn-sm btn-outline-info">Last Result</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0">No quizzes created yet.</p>
            @endif
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Assignments</h5>
                @if($canManageCourse)
                    <a href="{{ route('assignments.create', $course->id) }}" class="btn btn-sm btn-success">Create Assignment</a>
                @endif
            </div>

            @if($course->assignments->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Due Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($course->assignments as $assignment)
                                <tr>
                                    <td>{{ $assignment->title }}</td>
                                    <td>{{ ucfirst($assignment->type) }}</td>
                                    <td>{{ $assignment->due_at ? $assignment->due_at->format('d M Y H:i') : 'No deadline' }}</td>
                                    <td>
                                        <a href="{{ route('assignments.show', $assignment->id) }}" class="btn btn-sm btn-primary">
                                            {{ $isStudent ? 'Open Assignment' : 'View Assignment' }}
                                        </a>
                                        @if($canManageCourse)
                                            <a href="{{ route('assignments.submissions', $assignment->id) }}" class="btn btn-sm btn-outline-info">Submissions</a>
                                        @elseif($isStudent && in_array($assignment->id, $assignmentSubmissionIds ?? []))
                                            <span class="badge bg-success">Submitted</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0">No assignments created yet.</p>
            @endif
        </div>
    </div>
</div>
@stop
