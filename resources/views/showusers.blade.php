@extends('layouts.layout')

@section('styles')
<style>
    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    }

    thead {
        background-color: #4A90E2;
        color: #fff;
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tbody tr:hover {
        background-color: #eef6fc;
    }

    .btn-action {
        color: #fff;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-block;
        margin-right: 6px;
    }

    .btn-approve {
        background-color: #2563eb;
    }

    .btn-approve:hover {
        background-color: #1d4ed8;
        color: #fff;
    }

    .btn-reject {
        background-color: #dc2626;
    }

    .btn-reject:hover {
        background-color: #b91c1c;
        color: #fff;
    }
</style>
@stop

@section('content')
<table class="table-auto border-collapse border border-gray-300 w-full">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-4 py-2">#</th>
            <th class="border px-4 py-2">Name</th>
            <th class="border px-4 py-2">Email</th>
            <th class="border px-4 py-2">Status</th>
            <th class="border px-4 py-2">Role</th>
            <th class="border px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $index => $user)
            @php
                $isApproved = in_array((string) $user->status, ['verified', '1'], true);
            @endphp
            <tr class="{{ $index % 2 == 0 ? 'bg-gray-50' : '' }}">
                <td class="border px-4 py-2">{{ $index + 1 }}</td>
                <td class="border px-4 py-2">{{ $user->name }}</td>
                <td class="border px-4 py-2">{{ $user->email }}</td>
                <td class="border px-4 py-2">
                    @if($isApproved)
                        <span class="text-green-600 font-semibold">Approved</span>
                    @else
                        <span class="text-red-600 font-semibold">Not Approved</span>
                    @endif
                </td>
                <td class="border px-4 py-2">{{ ucfirst($user->role) }}</td>
                <td class="border px-4 py-2">
                    @if($isApproved)
                        <a href="{{ url('/admin/reject', $user->id) }}"
                           class="btn-action btn-reject"
                           onclick="return confirm('Reject this user account?')">
                            Reject
                        </a>
                    @else()

                    <a href="{{ url('/admin/approve', $user->id) }}" class="btn-action btn-approve">
                        {{ 'Approve' }}
                    </a>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@stop
