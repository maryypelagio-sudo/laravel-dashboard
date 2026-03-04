@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title mb-0">Equipment Management</h2>
        <a href="{{ route('equipment.create') }}" class="btn btn-primary"
            style="background-color: #2563eb; border: none; border-radius: 8px; font-weight: 600;">+ Add Equipment</a>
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
                            <th class="py-3">Status</th>
                            <th class="py-3">Assigned To</th>
                            <th class="text-end pe-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($equipment as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark">{{ $item->name }}</div>
                                    <div class="small text-muted">{{ $item->model ?? '-' }}</div>
                                </td>
                                <td>{{ $item->category ?? '-' }}</td>
                                <td>
                                    @php
                                        $statusClass = match ($item->status) {
                                            'active' => 'bg-success',
                                            'maintenance' => 'bg-warning',
                                            'archived' => 'bg-secondary',
                                            default => 'bg-light'
                                        };
                                    @endphp
                                    <span class="badge rounded-pill {{ $statusClass }} px-3 py-2">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>{{ $item->assignedTo->name ?? 'Unassigned' }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('equipment.edit', $item) }}" class="btn btn-sm btn-outline-primary"
                                            style="border-radius: 6px;">Edit</a>
                                        <form action="{{ route('equipment.destroy', $item) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this equipment?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-warning"
                                                style="border-radius: 6px;">Archive</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">No equipment found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection