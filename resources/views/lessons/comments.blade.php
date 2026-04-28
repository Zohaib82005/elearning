@extends('layouts.layout')

@section('content')
<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Lecture Comments: {{ $lesson->title }}</h3>
        <a href="{{ route('courses.details', $lesson->course_id) }}" class="btn btn-outline-secondary">Back to Course</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3">Post Your Doubt / Comment</h5>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('lessons.comments.store', $lesson->id) }}">
                @csrf
                <div class="mb-3">
                    <textarea name="comment" class="form-control" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Post Comment</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Discussion on this Lecture</h5>
            @if($comments->count())
                @foreach($comments as $comment)
                    <div class="border rounded p-3 mb-2">
                        <div class="d-flex justify-content-between mb-1">
                            <strong>{{ $comment->user->name ?? 'Unknown' }}</strong>
                            <small class="text-muted">{{ $comment->created_at->format('d M Y H:i') }}</small>
                        </div>
                        <p class="mb-0">{{ $comment->comment }}</p>
                    </div>
                @endforeach
            @else
                <p class="text-muted mb-0">No comments yet.</p>
            @endif
        </div>
    </div>
</div>
@stop
