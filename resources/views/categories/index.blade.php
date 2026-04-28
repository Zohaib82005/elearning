@extends('layouts/layout')

@section('styles')
<style>
.category-page {
    max-width: 980px;
    margin: 40px auto;
    padding: 0 16px;
}

.category-grid {
    display: grid;
    grid-template-columns: 1fr 1.4fr;
    gap: 24px;
}

.card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
    padding: 24px;
}

.card h3 {
    margin-bottom: 16px;
    font-size: 20px;
    color: #1f2937;
}

.form-group {
    margin-bottom: 14px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
}

.form-group input {
    width: 100%;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 10px 12px;
}

.btn-primary {
    border: 0;
    background: #0ea5e9;
    color: #ffffff;
    border-radius: 8px;
    padding: 10px 16px;
}

.btn-danger {
    border: 0;
    background: #ef4444;
    color: #ffffff;
    border-radius: 8px;
    padding: 6px 10px;
}

.alert {
    border-radius: 8px;
    padding: 12px;
    margin-bottom: 16px;
}

.alert-success {
    background: #e8fff3;
    border: 1px solid #a7f3d0;
    color: #065f46;
}

.alert-error {
    background: #fff1f2;
    border: 1px solid #fecdd3;
    color: #9f1239;
}

.table {
    width: 100%;
    border-collapse: collapse;
}

.table th,
.table td {
    border-bottom: 1px solid #e5e7eb;
    padding: 10px 8px;
    text-align: left;
}

@media (max-width: 900px) {
    .category-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@stop

@section('content')
<div class="category-page">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="category-grid">
        <div class="card">
            <h3>Add Category</h3>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Category Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Example: Web Development" required>
                </div>
                <button type="submit" class="btn-primary">Save Category</button>
            </form>
        </div>

        <div class="card">
            <h3>All Categories ({{ $categories->count() }})</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->created_at?->format('Y-m-d') }}</td>
                            <td>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">No categories available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop
