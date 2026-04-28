@extends('layouts.layout')

@section('content')
<div class="container mt-4 mb-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Submissions: {{ $assignment->title }}</h3>
                <a href="{{ route('courses.details', $assignment->course_id) }}" class="btn btn-outline-secondary">Back to Course</a>
            </div>

            @if($submissions->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Submitted At</th>
                                <th>Status</th>
                                <th>Content</th>
                                <th>Manual Marking</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($submissions as $submission)
                                <tr>
                                    <td>{{ $submission->student->name ?? 'N/A' }}</td>
                                    <td>{{ $submission->submitted_at ? $submission->submitted_at->format('d M Y H:i') : 'N/A' }}</td>
                                    <td>{{ ucfirst($submission->status) }}</td>
                                    <td>
                                        <div class="small">{{ \Illuminate\Support\Str::limit($submission->submission_text, 80) ?: 'No text' }}</div>
                                        @if($submission->file_path)
                                            <a target="_blank" href="{{ asset('storage/' . $submission->file_path) }}">Open File</a>
                                        @endif
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('assignments.grade', $submission->id) }}">
                                            @csrf
                                            <div class="mb-2">
                                                <input type="number" name="marks" class="form-control form-control-sm" min="0" placeholder="Marks" value="{{ $submission->marks }}">
                                            </div>
                                            <div class="mb-2">
                                                <textarea name="instructor_feedback" class="form-control form-control-sm" rows="2" placeholder="Feedback" required>{{ $submission->instructor_feedback }}</textarea>
                                            </div>
                                            <button type="submit" class="btn btn-sm btn-primary">Save Feedback</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0">No submissions yet.</p>
            @endif
        </div>
    </div>
</div>
@stop
