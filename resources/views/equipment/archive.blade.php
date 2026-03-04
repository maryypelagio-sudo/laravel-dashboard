@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title mb-0">Archived Equipment</h2>
        <a href="{{ route('equipment.index') }}" class="btn btn-outline-primary"
            style="border-radius: 8px; font-weight: 600;">← Back to Equipment</a>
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
                            <th class="ps-4 py-3">Equipment</th>
                            <th class="py-3">Category</th>
                            <th class="py-3">Previous Assignee</th>
                            <th class="text-end pe-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($archived as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark text-muted" style="text-decoration: line-through;">
                                        {{ $item->name }}</div>
                                    <div class="small text-muted">{{ $item->model ?? '-' }}</div>
                                </td>
                                <td>{{ $item->category ?? '-' }}</td>
                                <td>{{ $item->assignedTo->name ?? 'Unassigned' }}</td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('equipment.restore', $item) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-outline-success"
                                            style="border-radius: 6px;">Restore</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">No archived equipment found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection