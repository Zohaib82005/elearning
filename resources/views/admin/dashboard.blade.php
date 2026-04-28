@extends('layouts.layout')

@section('content')
<div class="container mt-4 mb-5">
    <h2 class="mb-4">Admin Platform Statistics</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Users</h6>
                    <h3 class="mb-0">{{ $totalUsers }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Active Users</h6>
                    <h3 class="mb-0">{{ $activeUsers }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Courses</h6>
                    <h3 class="mb-0">{{ $totalCourses }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Enrollments</h6>
                    <h3 class="mb-0">{{ $totalEnrollments }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="mb-3">Engagement Snapshot</h5>
                    <p class="mb-2">Students Enrolled in at least one course: <strong>{{ $enrolledStudents }}</strong></p>
                    <p class="mb-2">New users this month: <strong>{{ $newUsersThisMonth }}</strong></p>
                    <p class="mb-0">New enrollments this month: <strong>{{ $newEnrollmentsThisMonth }}</strong></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="mb-3">Admin Actions</h5>
                    <a href="{{ url('/admin/allusers') }}" class="btn btn-primary btn-sm me-2">Manage Users</a>
                    <a href="{{ route('admin.courses.monitor') }}" class="btn btn-outline-primary btn-sm">Monitor & Moderate Content</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Recently Added Courses</h5>
            @if($recentCourses->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Instructor</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentCourses as $course)
                                <tr>
                                    <td>{{ $course->id }}</td>
                                    <td>{{ $course->title }}</td>
                                    <td>{{ $course->instructor->name ?? 'N/A' }}</td>
                                    <td>{{ $course->created_at?->format('d M Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0">No course records available.</p>
            @endif
        </div>
    </div>
</div>
@stop
