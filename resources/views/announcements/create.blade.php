@extends('layouts.layout')

@section('content')
<div class="container mt-4 mb-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="mb-3">Send Announcement</h3>
            <p class="text-muted">Course: {{ $course->title }}. This will be visible to enrolled students in course details and My Learning.</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('announcements.store', $course->id) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Publish Announcement</button>
                <a href="{{ route('courses.details', $course->id) }}" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@stop
