@extends('layouts.layout')

@section('content')
<div class="container mt-4 mb-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="mb-3">Create Assignment</h3>
            <p class="text-muted">Practice assignments are self-learning only. Graded assignments require manual marking and feedback.</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('assignments.store', $courseId) }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select" required>
                            <option value="practice">Practice</option>
                            <option value="graded">Graded</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Max Marks (graded only)</label>
                        <input type="number" name="max_marks" class="form-control" min="1" max="1000" value="{{ old('max_marks') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Due Date (optional)</label>
                        <input type="datetime-local" name="due_at" class="form-control" value="{{ old('due_at') }}">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">Save Assignment</button>
                    <a href="{{ route('courses.details', $courseId) }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop
