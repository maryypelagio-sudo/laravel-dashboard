<?php

namespace App\Http\Controllers;

use App\Models\EquipmentRequest;
use App\Models\Equipment;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalEmployees' => Employee::count(),
            'activeEquipment' => Equipment::where('status', 'active')->count(),
            'maintenanceEquipment' => Equipment::where('status', 'maintenance')->count(),
            'archivedEquipment' => Equipment::where('status', 'archived')->count(),
            'pendingRequests' => EquipmentRequest::where('status', 'pending')->count(),
        ];

        $recentRequests = EquipmentRequest::with(['employee', 'equipment'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentRequests'));
    }
}
