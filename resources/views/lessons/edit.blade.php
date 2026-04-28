@extends('layouts.layout')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Lesson</h5>
                    <a href="{{ route('courses.details', $course->id) }}" class="btn btn-sm btn-outline-secondary">Back</a>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('lessons.update', ['course' => $course->id, 'lesson' => $lesson->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">Lesson Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $lesson->title) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="type" class="form-label">Type</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="video" {{ old('type', $lesson->type) === 'video' ? 'selected' : '' }}>Video</option>
                                <option value="pdf" {{ old('type', $lesson->type) === 'pdf' ? 'selected' : '' }}>PDF</option>
                                <option value="presentation" {{ old('type', $lesson->type) === 'presentation' ? 'selected' : '' }}>Presentation</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Current File</label>
                            @if($lesson->contentlink)
                                <div>
                                    <a href="{{ asset('storage/' . $lesson->contentlink) }}" target="_blank" class="btn btn-sm btn-outline-primary">Open Current File</a>
                                </div>
                            @else
                                <p class="text-muted mb-0">No file available.</p>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="contentlink" class="form-label">Replace File (Optional)</label>
                            <input type="file" class="form-control" id="contentlink" name="contentlink" accept=".mp4,.mov,.avi,.pdf,.ppt,.pptx">
                            <small class="text-muted">Leave empty to keep existing file.</small>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Lesson</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
