@extends('layouts.layout')

@section('content')
<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">{{ $topic->title }}</h3>
        <a href="{{ route('forums.index', $topic->course_id) }}" class="btn btn-outline-secondary">Back to Forum</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <h5 class="mb-2">Original Question</h5>
                <span class="text-muted small">{{ $topic->user->name ?? 'Unknown' }}</span>
            </div>
            <p class="mb-0">{{ $topic->body }}</p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3">Replies</h5>
            @if($topic->replies->count())
                @foreach($topic->replies as $reply)
                    <div class="border rounded p-3 mb-2">
                        <div class="d-flex justify-content-between mb-1">
                            <strong>{{ $reply->user->name ?? 'Unknown' }}</strong>
                            <small class="text-muted">{{ $reply->created_at->format('d M Y H:i') }}</small>
                        </div>
                        <p class="mb-0">{{ $reply->body }}</p>
                    </div>
                @endforeach
            @else
                <p class="text-muted mb-0">No replies yet.</p>
            @endif
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Post Reply</h5>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('forums.replies.store', $topic->id) }}">
                @csrf
                <div class="mb-3">
                    <textarea name="body" class="form-control" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Reply</button>
            </form>
        </div>
    </div>
</div>
@stop
