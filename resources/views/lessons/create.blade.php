@extends('layouts.layout')

@section('styles')
<style>
.lesson-form-card {
    max-width: 700px;
    margin: 30px auto;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    background: #fff;
}
</style>
@stop

@section('content')
<div class="container">
    <div class="lesson-form-card p-4 p-md-5">
        <h3 class="mb-2">Add Lesson</h3>
        <p class="text-muted mb-4">Course: {{ $course->title }}</p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('lessons.store', $course->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Lesson Title</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}"
                       class="form-control @error('title') is-invalid @enderror" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                    <option value="">Select lesson type</option>
                    <option value="video" {{ old('type') === 'video' ? 'selected' : '' }}>Video</option>
                    <option value="pdf" {{ old('type') === 'pdf' ? 'selected' : '' }}>PDF</option>
                    <option value="presentation" {{ old('type') === 'presentation' ? 'selected' : '' }}>Presentation</option>
                </select>
                @error('type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="contentlink" class="form-label">Lesson File</label>
                <input type="file" id="contentlink" name="contentlink"
                       class="form-control @error('contentlink') is-invalid @enderror"
                       accept=".mp4,.mov,.avi,.pdf,.ppt,.pptx" required>
                @error('contentlink')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">Save Lesson</button>
                <a href="{{ route('courses.show') }}" class="btn btn-outline-secondary">Back to Courses</a>
            </div>
        </form>
    </div>
</div>
@stop
