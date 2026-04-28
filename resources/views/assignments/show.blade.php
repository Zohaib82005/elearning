@extends('layouts.layout')

@section('content')
<div class="container mt-4 mb-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">{{ $assignment->title }}</h3>
                <a href="{{ route('courses.details', $assignment->course_id) }}" class="btn btn-outline-secondary">Back to Course</a>
            </div>

            <p class="mb-2">{{ $assignment->description }}</p>
            <p class="text-muted mb-0">
                Type: {{ ucfirst($assignment->type) }}
                @if($assignment->requires_manual_grading)
                    | Manual grading required
                @else
                    | Self-learning practice task
                @endif
                @if($assignment->due_at)
                    | Due: {{ $assignment->due_at->format('d M Y H:i') }}
                @endif
            </p>
        </div>
    </div>

    @if(auth()->check() && auth()->user()->role === 'student')
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Submit Assignment</h5>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('assignments.submit', $assignment->id) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Submission Text</label>
                        <textarea name="submission_text" class="form-control" rows="5">{{ old('submission_text', $submission->submission_text ?? '') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Upload File (optional)</label>
                        <input type="file" name="file" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

                @if($submission)
                    <hr>
                    <h6>Current Submission Status</h6>
                    <p class="mb-1">Status: <span class="badge bg-{{ $submission->status === 'graded' ? 'success' : 'secondary' }}">{{ ucfirst($submission->status) }}</span></p>
                    @if($submission->marks !== null)
                        <p class="mb-1">Marks: {{ $submission->marks }}{{ $assignment->max_marks ? '/' . $assignment->max_marks : '' }}</p>
                    @endif
                    @if($submission->instructor_feedback)
                        <p class="mb-0">Feedback: {{ $submission->instructor_feedback }}</p>
                    @endif
                @endif
            </div>
        </div>
    @endif
</div>
@stop
