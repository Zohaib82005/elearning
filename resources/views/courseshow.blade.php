    @extends('layouts.layout')
 @section('styles')
 <style>
  </style>
 @stop
 @section('content')

<div class="container mt-4">
    <h2 class="mb-4">Courses List</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('courses.show') }}" class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="text" id="searchInput" class="form-control" placeholder="Search by course title...">
        </div>
        <div class="col-md-3">
            <select name="category_id" id="categoryFilter" class="form-select">
                <option value="">All Subjects</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="instructor_id" id="instructorFilter" class="form-select">
                <option value="">All Instructors</option>
                @foreach($instructors as $instructor)
                    <option value="{{ $instructor->id }}" {{ request('instructor_id') == $instructor->id ? 'selected' : '' }}>{{ $instructor->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="difficulty" id="difficultyFilter" class="form-select">
                <option value="">All Levels</option>
                <option value="beginner" {{ request('difficulty') == 'beginner' ? 'selected' : '' }}>Beginner</option>
                <option value="intermediate" {{ request('difficulty') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                <option value="advanced" {{ request('difficulty') == 'advanced' ? 'selected' : '' }}>Advanced</option>
            </select>
        </div>
        <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-primary">Go</button>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Thumbnail</th>
                <th>Category</th>
                <th>Title</th>
                <th>Description</th>
                <th>Difficulty</th>
                <th>Tags</th>
                <th>Learning Outcomes</th>
                <th width="180">Action</th>
				<th width="180">Action</th> 
            </tr>
        </thead>
        <tbody  id="coursesTable">
            @forelse($courses as $key => $course)
                @php
                    $canManageLessons = in_array(auth()->user()->role, ['instructor', 'teacher']);
                @endphp
                <tr>
                    <td>{{ $course->id  }}</td>

                    {{-- Thumbnail --}}
                    <td>
                        @if($course->thumbnail)
                           @php
    $ext = pathinfo($course->thumbnail, PATHINFO_EXTENSION);
    $videoType = match($ext) {
        'mp4' => 'video/mp4',
        'mov' => 'video/quicktime',
        'avi' => 'video/x-msvideo',
        default => 'video/mp4'
    };
@endphp

                            
							 @if(in_array($ext, ['jpg','jpeg','png']))
                    <img src="{{ asset('storage/' . $course->thumbnail) }}" width="100" alt="image">
                @elseif(in_array($ext, ['mp4','mov','avi']))
                    <video width="200" controls>
                        <source src="{{ asset('storage/' . $course->thumbnail) }}" type="{{ $videoType }}">
                        Your browser does not support the video tag.
                    </video>
                @elseif($ext == 'pdf')
                    <a href="{{ asset('storage/' . $course->thumbnail) }}" target="_blank">View PDF</a>
                @endif
                        @endif
                    </td>

                    {{-- Category --}}
                    <td>{{ $course->category->name ?? 'N/A' }}</td>

                    {{-- Title --}}
                    <td>{{ $course->title }}</td>

                    {{-- Description --}}
                    <td>{{ Str::limit($course->description, 50) }}</td>

                    {{-- Difficulty --}}
                    <td>{{ ucfirst($course->difficulty) }}</td>

                    <td>{{ $course->tags ?: 'N/A' }}</td>

                    <td>{{ $course->clo ?: 'N/A' }}</td>

                    {{-- Actions --}}
                    <td>
					@if($canManageLessons)
                        <div class="d-flex gap-2">
						<a href="{{ route('lessons.create', $course->id) }}"
						   class="btn btn-sm btn-success">
						   Add Lesson
						</a>

                        <a href="{{ url('courses/details', $course->id) }}"
                           class="btn btn-sm btn-info text-white">
                           View Details
                        </a>
                        </div>
					@elseif(in_array($course->id, $enrolledIds))
                        <button class="btn btn-success" disabled>Enrolled</button>
                    @else
					<form action="{{ url('course/enroll', $course->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-primary">Enroll</button>
                    </form>
					@endif
					</td>
					<td>
                    @if($canManageLessons)

                        <a href="{{ url('course/edit', $course->id) }}" 
                           class="btn btn-sm btn-primary">
                           Edit
                        </a>

                        <form action="{{ url('course/destroy', $course->id) }}" 
                              method="GET" 
                              class="d-inline">
                            @csrf
                             

                            <button type="submit" 
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure?')">
                                Delete
                            </button>
                        </form>
					  @endif
                      @if(!$canManageLessons)
                        @php
                            $isBookmarked = auth()->user()->bookmarkedCourses->contains($course->id);
                        @endphp
                        @if($isBookmarked)
                            <form action="{{ route('bookmarks.destroy', $course->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Unbookmark</button>
                            </form>
                        @else
                            <form action="{{ route('bookmarks.store', $course->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary">Bookmark</button>
                            </form>
                        @endif

                        <a href="{{ url('courses/details', $course->id) }}"
                           class="btn btn-sm btn-info text-white">
                           View Details
                        </a>
                      @endif
						 
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">No Data Found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
 @stop 
@section('scripts')
<script>
 document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const instructorFilter = document.getElementById('instructorFilter');
    const difficultyFilter = document.getElementById('difficultyFilter');
    const coursesTable = document.getElementById('coursesTable');

    const fetchCourses = (query = '') => {
        const params = new URLSearchParams({
            query,
            category_id: categoryFilter ? categoryFilter.value : '',
            instructor_id: instructorFilter ? instructorFilter.value : '',
            difficulty: difficultyFilter ? difficultyFilter.value : ''
        });

        fetch(`{{ route('courses.search') }}?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            coursesTable.innerHTML = data.table_data;
        })
        .catch(error => console.error(error));
    };

    // Trigger search on keyup
    searchInput.addEventListener('keyup', function() {
        let query = this.value.trim();

        // If input is empty, fetch all courses
        fetchCourses(query);
    });

    [categoryFilter, instructorFilter, difficultyFilter].forEach((element) => {
        if (!element) {
            return;
        }

        element.addEventListener('change', function() {
            fetchCourses(searchInput.value.trim());
        });
    });
});
</script>
  @stop 