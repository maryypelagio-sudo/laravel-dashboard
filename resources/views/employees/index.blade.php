@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title mb-0">Manage Employees</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('employees.requests') }}" class="btn btn-outline-secondary"
                style="border-radius: 8px; font-weight: 600;">View Requests</a>
            <a href="{{ route('employees.approved') }}" class="btn btn-outline-secondary"
                style="border-radius: 8px; font-weight: 600;">View Approved</a>
            <a href="{{ route('employees.create') }}" class="btn btn-primary"
                style="background-color: #2563eb; border: none; border-radius: 8px; font-weight: 600;">+ Add Employee</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3">Name</th>
                            <th class="py-3">Email</th>
                            <th class="py-3">Department</th>
                            <th class="py-3">Role</th>
                            <th class="text-end pe-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark">{{ $employee->name }}</div>
                                    <div class="small text-muted">{{ $employee->position }}</div>
                                </td>
                                <td>{{ $employee->email }}</td>
                                <td>{{ $employee->department ?? '-' }}</td>
                                <td>
                                    <span class="badge rounded-pill bg-light text-dark border px-3 py-2">
                                        {{ $employee->role->name ?? 'None' }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('employees.edit', $employee) }}"
                                            class="btn btn-sm btn-outline-primary" style="border-radius: 6px;">Edit</a>
                                        <form action="{{ route('employees.destroy', $employee) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                style="border-radius: 6px;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">No employees found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection