@extends('layouts.layout')

@section('content')
<div class="container mt-4 mb-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">{{ $quiz->title }}</h3>
                <a href="{{ route('courses.details', $quiz->course_id) }}" class="btn btn-outline-secondary">Back to Course</a>
            </div>

            <p class="mb-2">{{ $quiz->description }}</p>
            <p class="text-muted mb-3">
                Type: {{ strtoupper(str_replace('_', ' ', $quiz->type)) }}
                | Pass Mark: {{ $quiz->pass_mark }}%
                @if($quiz->is_final)
                    | Final Quiz/Test
                @endif
            </p>

            @if(!$isStudent)
                <div class="alert alert-info">Instructor preview mode. Students will receive instant auto-grading feedback after submission.</div>
            @endif

            @if($isStudent)
                <form method="POST" action="{{ route('quizzes.submit', $quiz->id) }}">
                    @csrf
                    @foreach($quiz->questions as $index => $question)
                        <div class="border rounded p-3 mb-3">
                            <h6 class="mb-2">Q{{ $index + 1 }}. {{ $question->question }} <span class="text-muted">({{ $question->marks }} mark)</span></h6>

                            @if($question->type === 'mcq' && is_array($question->options))
                                @foreach($question->options as $option)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}" id="q{{ $question->id }}_{{ md5($option) }}" required>
                                        <label class="form-check-label" for="q{{ $question->id }}_{{ md5($option) }}">{{ $option }}</label>
                                    </div>
                                @endforeach
                            @elseif($question->type === 'true_false')
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" value="true" id="q{{ $question->id }}_true" required>
                                    <label class="form-check-label" for="q{{ $question->id }}_true">True</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" value="false" id="q{{ $question->id }}_false" required>
                                    <label class="form-check-label" for="q{{ $question->id }}_false">False</label>
                                </div>
                            @else
                                <input type="text" name="answers[{{ $question->id }}]" class="form-control" required>
                            @endif
                        </div>
                    @endforeach

                    <button type="submit" class="btn btn-primary">Submit Quiz</button>
                    @if($latestAttempt)
                        <a href="{{ route('quizzes.results', $latestAttempt->id) }}" class="btn btn-outline-info">View Last Attempt</a>
                    @endif
                </form>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Question</th>
                                <th>Type</th>
                                <th>Correct Answer</th>
                                <th>Marks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($quiz->questions as $index => $question)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $question->question }}</td>
                                    <td>{{ strtoupper($question->type) }}</td>
                                    <td>{{ $question->correct_answer }}</td>
                                    <td>{{ $question->marks }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@stop
