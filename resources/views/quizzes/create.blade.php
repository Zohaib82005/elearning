@extends('layouts.layout')

@section('content')
<div class="container mt-4 mb-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="mb-3">Create Quiz</h3>
            <p class="text-muted">Supported question types: MCQ, True/False, Fill in the blank.</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('quizzes.store', $courseId) }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Quiz Type</label>
                        <select name="type" class="form-select" required>
                            <option value="mixed">Mixed</option>
                            <option value="mcq">MCQ</option>
                            <option value="true_false">True/False</option>
                            <option value="fill_blank">Fill In The Blank</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Pass Mark (%)</label>
                        <input type="number" name="pass_mark" class="form-control" value="{{ old('pass_mark', 50) }}" min="1" max="100" required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="is_final" value="1" id="isFinal" {{ old('is_final') ? 'checked' : '' }}>
                            <label class="form-check-label" for="isFinal">
                                Final quiz/test for certificate
                            </label>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <h5>Questions</h5>
                <p class="text-muted">Use | to separate MCQ options, for example: A|B|C|D</p>

                @for($i = 0; $i < 3; $i++)
                    <div class="border rounded p-3 mb-3">
                        <h6>Question {{ $i + 1 }}</h6>
                        <div class="mb-2">
                            <label class="form-label">Question Text</label>
                            <input type="text" name="questions[{{ $i }}][question]" class="form-control" value="{{ old('questions.' . $i . '.question') }}" required>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label">Question Type</label>
                                <select name="questions[{{ $i }}][type]" class="form-select" required>
                                    <option value="mcq">MCQ</option>
                                    <option value="true_false">True/False</option>
                                    <option value="fill_blank">Fill In The Blank</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Correct Answer</label>
                                <input type="text" name="questions[{{ $i }}][correct_answer]" class="form-control" value="{{ old('questions.' . $i . '.correct_answer') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Marks</label>
                                <input type="number" name="questions[{{ $i }}][marks]" class="form-control" min="1" value="{{ old('questions.' . $i . '.marks', 1) }}" required>
                            </div>
                        </div>
                        <div class="mt-2">
                            <label class="form-label">MCQ Options (for MCQ only)</label>
                            <input type="text" name="questions[{{ $i }}][options]" class="form-control" value="{{ old('questions.' . $i . '.options') }}">
                        </div>
                        <div class="mt-2">
                            <label class="form-label">Feedback if wrong (optional)</label>
                            <input type="text" name="questions[{{ $i }}][feedback]" class="form-control" value="{{ old('questions.' . $i . '.feedback') }}">
                        </div>
                    </div>
                @endfor

                <button type="submit" class="btn btn-success">Save Quiz</button>
                <a href="{{ route('courses.details', $courseId) }}" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@stop
