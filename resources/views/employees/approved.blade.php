@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title mb-0">Approved Employees</h2>
        <a href="{{ route('employees.index') }}" class="btn btn-outline-primary"
            style="border-radius: 8px; font-weight: 600;">← Back to Employees</a>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <p class="text-muted">This is a placeholder for the Approved Employees page. Here you will see a list of all
                approved staff members.</p>
        </div>
    </div>
@endsection