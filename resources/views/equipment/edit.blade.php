@extends('layouts.app')

@section('content')
<div style="color: #1e3a8a; font-size: 24px; font-weight: 700; margin-bottom: 20px;">Edit Equipment</div>

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('equipment.update', $equipment) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="{{ $equipment->name }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Model</label>
                <input type="text" name="model" class="form-control" value="{{ $equipment->model }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Serial Number</label>
                <input type="text" name="serial_number" class="form-control" value="{{ $equipment->serial_number }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" value="{{ $equipment->category }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" name="price" step="0.01" class="form-control" value="{{ $equipment->price }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="active" @if($equipment->status == 'active') selected @endif>Active</option>
                    <option value="maintenance" @if($equipment->status == 'maintenance') selected @endif>Maintenance</option>
                    <option value="archived" @if($equipment->status == 'archived') selected @endif>Archived</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Assign To Employee</label>
                <select name="assigned_to" class="form-control">
                    <option value="">Unassigned</option>
                    @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" @if($emp->id == $equipment->assigned_to) selected @endif>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control">{{ $equipment->description }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('equipment.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
