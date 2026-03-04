@extends('layouts.app')

@section('content')
    <div class="mb-4" id="dashboard-header">
        <h2 class="page-title mb-1">Dashboard Overview</h2>
        <p class="text-muted">Welcome back! Here's what's happening in your inventory today.</p>
    </div>

    <!-- Statistics Grid -->
    <div class="row g-4 mb-5" id="stats-grid">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" id="card-total-employees" style="border-left: 4px solid #2563eb !important; border-radius: 12px;">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase mb-2">Total Employees</div>
                    <div class="h3 mb-0 fw-bold text-dark">{{ $stats['totalEmployees'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" id="card-active-equipment" style="border-left: 4px solid #10b981 !important; border-radius: 12px;">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase mb-2">Active Equipment</div>
                    <div class="h3 mb-0 fw-bold text-dark">{{ $stats['activeEquipment'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" id="card-maintenance-equipment" style="border-left: 4px solid #f59e0b !important; border-radius: 12px;">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase mb-2">Maintenance</div>
                    <div class="h3 mb-0 fw-bold text-dark">{{ $stats['maintenanceEquipment'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" id="card-pending-requests" style="border-left: 4px solid #ef4444 !important; border-radius: 12px;">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase mb-2">Pending Requests</div>
                    <div class="h3 mb-0 fw-bold text-dark">{{ $stats['pendingRequests'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4" id="dashboard-main-content">
        <!-- Recent Requests Table -->
        <div class="col-lg-8" id="recent-requests-section">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold">Recent Requests</h5>
                    <span class="badge bg-light text-primary rounded-pill px-3 py-2 fw-semibold">Last 5 Activities</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="recent-requests-table">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3">Employee</th>
                                    <th class="py-3">Equipment</th>
                                    <th class="py-3">Status</th>
                                    <th class="text-end pe-4 py-3">Date Requested</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentRequests as $request)
                                    <tr id="request-row-{{ $request->id }}">
                                        <td class="ps-4">
                                            <div class="fw-semibold text-dark">{{ $request->employee->name }}</div>
                                            <div class="small text-muted">{{ $request->employee->department }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-medium text-dark">{{ $request->equipment->name }}</div>
                                            <div class="small text-muted">{{ $request->equipment->model }}</div>
                                        </td>
                                        <td>
                                            @php
                                                $statusClass = match($request->status) {
                                                    'pending' => 'bg-warning text-dark',
                                                    'approved' => 'bg-success text-white',
                                                    'rejected' => 'bg-danger text-white',
                                                    'archived' => 'bg-secondary text-white',
                                                    default => 'bg-light text-dark'
                                                };
                                            @endphp
                                            <span class="badge rounded-pill {{ $statusClass }} px-3 py-2" id="request-badge-{{ $request->id }}">
                                                {{ ucfirst($request->status) }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-4 text-muted small">
                                            {{ $request->created_at->format('M d, Y') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted" id="no-requests-msg">
                                            <div class="mb-2 h3">📭</div>
                                            No recent requests found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white py-3 text-center border-0 border-top">
                    <a href="{{ route('employees.requests') }}" class="btn btn-link text-decoration-none fw-bold small" id="view-all-requests-link">View All Employee Requests →</a>
                </div>
            </div>
        </div>

        <!-- Inventory Health/Summary -->
        <div class="col-lg-4" id="inventory-summary-section">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="card-title mb-0 fw-bold">Inventory Status Distribution</h5>
                </div>
                <div class="card-body">
                    @php 
                        $totalEquipmentStatus = $stats['activeEquipment'] + $stats['maintenanceEquipment'] + $stats['archivedEquipment'];
                        $totalForBar = max(1, $totalEquipmentStatus);
                        $activePercent = ($stats['activeEquipment'] / $totalForBar) * 100;
                        $maintPercent = ($stats['maintenanceEquipment'] / $totalForBar) * 100;
                        $archPercent = ($stats['archivedEquipment'] / $totalForBar) * 100;
                    @endphp
                    
                    <div class="mb-4" id="status-active">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="small fw-semibold text-muted">Active Equipment</div>
                            <div class="small fw-bold text-success">{{ round($activePercent) }}%</div>
                        </div>
                        <div class="progress" style="height: 10px; border-radius: 5px; background-color: #f1f5f9;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $activePercent }}%; border-radius: 5px;"></div>
                        </div>
                        <div class="mt-1 small text-muted text-end">{{ $stats['activeEquipment'] }} units</div>
                    </div>

                    <div class="mb-4" id="status-maintenance">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="small fw-semibold text-muted">Under Maintenance</div>
                            <div class="small fw-bold text-warning">{{ round($maintPercent) }}%</div>
                        </div>
                        <div class="progress" style="height: 10px; border-radius: 5px; background-color: #f1f5f9;">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $maintPercent }}%; border-radius: 5px;"></div>
                        </div>
                        <div class="mt-1 small text-muted text-end">{{ $stats['maintenanceEquipment'] }} units</div>
                    </div>

                    <div class="mb-4" id="status-archived">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="small fw-semibold text-muted">Archived Items</div>
                            <div class="small fw-bold text-secondary">{{ round($archPercent) }}%</div>
                        </div>
                        <div class="progress" style="height: 10px; border-radius: 5px; background-color: #f1f5f9;">
                            <div class="progress-bar bg-secondary" role="progressbar" style="width: {{ $archPercent }}%; border-radius: 5px;"></div>
                        </div>
                        <div class="mt-1 small text-muted text-end">{{ $stats['archivedEquipment'] }} units</div>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 text-center p-3" style="border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                    <div class="small text-muted">Total Managed Assets: <strong>{{ $totalEquipmentStatus }}</strong></div>
                </div>
            </div>
        </div>
    </div>
@endsection