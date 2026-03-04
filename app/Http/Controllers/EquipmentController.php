<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Employee;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index()
    {
        // Only show active and maintenance equipment in the main list
        $equipment = Equipment::with('assignedTo')
            ->whereIn('status', ['active', 'maintenance'])
            ->get();
        return view('equipment.index', compact('equipment'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('equipment.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'model' => 'nullable|string',
            'serial_number' => 'nullable|unique:equipment,serial_number',
            'category' => 'nullable|string',
            'price' => 'nullable|numeric',
            'status' => 'required|in:active,maintenance,archived',
            'assigned_to' => 'nullable|exists:employees,id',
            'description' => 'nullable|string',
        ]);

        Equipment::create($validated);
        return redirect()->route('equipment.index')->with('success', 'Equipment added successfully!');
    }

    public function edit(Equipment $equipment)
    {
        $employees = Employee::all();
        return view('equipment.edit', compact('equipment', 'employees'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'model' => 'nullable|string',
            'serial_number' => 'nullable|unique:equipment,serial_number,' . $equipment->id,
            'category' => 'nullable|string',
            'price' => 'nullable|numeric',
            'status' => 'required|in:active,maintenance,archived',
            'assigned_to' => 'nullable|exists:employees,id',
            'description' => 'nullable|string',
        ]);

        $equipment->update($validated);
        return redirect()->route('equipment.index')->with('success', 'Equipment updated successfully!');
    }

    public function destroy(Equipment $equipment)
    {
        // Instead of deleting, we set the status to 'archived'
        $equipment->update(['status' => 'archived']);
        return redirect()->route('equipment.index')->with('success', 'Equipment moved to archive successfully!');
    }

    public function editList()
    {
        $equipment = Equipment::all();
        return view('equipment.edit-list', compact('equipment'));
    }

    public function archive()
    {
        $archived = Equipment::with('assignedTo')
            ->where('status', 'archived')
            ->get();
        return view('equipment.archive', compact('archived'));
    }

    public function restore(Equipment $equipment)
    {
        $equipment->update(['status' => 'active']);
        return redirect()->route('equipment.archive')->with('success', 'Equipment restored successfully!');
    }
}
