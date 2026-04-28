@extends('layouts.layout')

@section('content')
<div class="container mt-4 mb-5">
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Quiz Result</h3>
                <a href="{{ route('courses.details', $attempt->quiz->course_id) }}" class="btn btn-outline-secondary">Back to Course</a>
            </div>

            <h5>{{ $attempt->quiz->title }}</h5>
            <p class="mb-2">Score: {{ $attempt->score }}/{{ $attempt->total_marks }}</p>
            <p class="mb-2">Percentage: {{ $attempt->percentage }}%</p>
            <p class="mb-0">
                Status:
                @if($attempt->passed)
                    <span class="badge bg-success">Passed</span>
                @else
                    <span class="badge bg-danger">Failed</span>
                @endif
            </p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Instant Feedback</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Question</th>
                            <th>Your Answer</th>
                            <th>Correct Answer</th>
                            <th>Feedback</th>
                            <th>Marks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attempt->answers as $answer)
                            <tr>
                                <td>{{ $answer->question->question }}</td>
                                <td>{{ $answer->answer ?: 'No answer' }}</td>
                                <td>{{ $answer->question->correct_answer }}</td>
                                <td>{{ $answer->feedback }}</td>
                                <td>{{ $answer->marks_awarded }}/{{ $answer->question->marks }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop
