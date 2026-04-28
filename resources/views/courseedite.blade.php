  @extends('layouts/layout')
 @section('styles')
 <style>
 .course-form {
    width: 500px;
    margin: 40px auto;
    padding: 30px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
}

.course-form h2 {
    text-align: center;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: #333;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
    transition: 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #4f46e5;
    outline: none;
    box-shadow: 0 0 5px rgba(79,70,229,0.3);
}
.success-box {
    background: #e6ffed;
    color: #1a7f37;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: 1px solid #a6f4c5;
}
.btn-submit {
    width: 100%;
    padding: 12px;
    background: #4f46e5;
    color: #fff;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}
.error-box {
    background: #ffe6e6;
    color: #cc0000;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: 1px solid #ff9999;
}

.error-box ul {
    margin: 0;
    padding-left: 20px;
}
.btn-submit:hover {
    background: #3730a3;
} 
</style>
@stop
 @section('content')
 <form action="{{ url('course/update/' . $course->id) }}" method="POST" enctype="multipart/form-data" class="course-form">
    @csrf
 

    @if(session('success'))
        <div class="success-box" id="successMessage">
            {{ session('success') }}
        </div>

        <script>
            setTimeout(function(){
                document.getElementById('successMessage').style.display = 'none';
            }, 3000);
        </script>
    @endif

    @if ($errors->any())
        <div class="error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Category -->
    <div class="form-group">
        <label for="category_id">Category</label>
        <select name="category_id" id="category_id" required>
            <option value="">Select Category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" 
                    {{ old('category_id', $course->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Title -->
    <div class="form-group">
        <label for="title">Course Title</label>
        <input type="text" name="title" id="title" 
               value="{{ old('title', $course->title) }}" 
               placeholder="Enter course title" required>
    </div>

    <!-- Description -->
    <div class="form-group">
        <label for="description">Course Description</label>
        <textarea name="description" id="description" rows="5" placeholder="Enter course description">{{ old('description', $course->description) }}</textarea>
    </div>

    <!-- Difficulty -->
    <div class="form-group">
        <label for="difficulty">Difficulty Level</label>
        <select name="difficulty" id="difficulty" required>
            <option value="">Select Level</option>
            <option value="beginner" {{ old('difficulty', $course->difficulty) == 'beginner' ? 'selected' : '' }}>Beginner</option>
            <option value="intermediate" {{ old('difficulty', $course->difficulty) == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
            <option value="advanced" {{ old('difficulty', $course->difficulty) == 'advanced' ? 'selected' : '' }}>Advanced</option>
        </select>
    </div>

    <div class="form-group">
        <label for="tags">Tags</label>
        <input type="text" name="tags" id="tags"
               value="{{ old('tags', $course->tags) }}"
               placeholder="Example: laravel, backend, api">
        <small>Use commas to separate tags.</small>
    </div>

    <div class="form-group">
        <label for="clo">Course Learning Outcomes (CLO)</label>
        <textarea name="clo" id="clo" rows="3" placeholder="What learners will achieve">{{ old('clo', $course->clo) }}</textarea>
    </div>

    <!-- Thumbnail -->
    <div class="form-group">
        <label for="thumbnail">Course Thumbnail</label>
        @if($course->thumbnail)
            <div>
                <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="Current Thumbnail" width="120">
            </div>
        @endif
        <input type="file" name="thumbnail" id="thumbnail" accept="image/*,video/*,.pdf">
        <small>Leave blank to keep existing thumbnail</small>
    </div>

    <button type="submit" class="btn-submit">Update Course</button>
</form>
  @stop    

    

    