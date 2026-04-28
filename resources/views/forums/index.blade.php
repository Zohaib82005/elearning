@extends('layouts.layout')

@section('content')
<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Course Forum: {{ $course->title }}</h3>
        <a href="{{ route('courses.details', $course->id) }}" class="btn btn-outline-secondary">Back to Course</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3">Start a Discussion</h5>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('forums.topics.store', $course->id) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Question / Doubt</label>
                    <textarea name="body" class="form-control" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Post Topic</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Discussion Threads</h5>
            @if($topics->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Posted By</th>
                                <th>Replies</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topics as $topic)
                                <tr>
                                    <td>{{ $topic->title }}</td>
                                    <td>{{ $topic->user->name ?? 'Unknown' }}</td>
                                    <td>{{ $topic->replies->count() }}</td>
                                    <td>
                                        <a href="{{ route('forums.topics.show', $topic->id) }}" class="btn btn-sm btn-info text-white">Open Thread</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0">No discussion threads yet.</p>
            @endif
        </div>
    </div>
</div>
@stop
