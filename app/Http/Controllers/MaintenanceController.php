<?php
namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class MaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $query = MaintenanceRequest::with(['room', 'reporter', 'assignee']);

        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhereHas('room', function ($r) use ($search) {
                      $r->where('room_number', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->has('priority') && !empty($request->priority)) {
            $query->where('priority', $request->priority);
        }

        $maintenances = $query->latest()->paginate(15);
        return view('maintenances.index', compact('maintenances'));
    }

    public function create()
    {
        $rooms = Room::all();
        $staff = User::whereIn('role', ['admin', 'manager', 'housekeeping'])->get();
        return view('maintenances.create', compact('rooms', 'staff'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_id'         => 'required|exists:rooms,id',
            'assigned_to'     => 'nullable|exists:users,id',
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'priority'        => 'required|in:low,medium,high,urgent',
            'status'          => 'required|in:pending,in_progress,completed,cancelled',
            'scheduled_date'  => 'nullable|date',
            'completed_date'  => 'nullable|date',
            'estimated_cost'  => 'nullable|numeric|min:0',
            'actual_cost'     => 'nullable|numeric|min:0',
            'resolution_notes'=> 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $maintenance = MaintenanceRequest::create([
            'room_id'         => $request->room_id,
            'reported_by'     => Auth::id(),
            'assigned_to'     => $request->assigned_to,
            'title'           => $request->title,
            'description'     => $request->description,
            'priority'        => $request->priority,
            'status'          => $request->status,
            'scheduled_date'  => $request->scheduled_date,
            'completed_date'  => $request->completed_date,
            'resolution_notes'=> $request->resolution_notes,
            'estimated_cost'  => $request->estimated_cost,
            'actual_cost'     => $request->actual_cost,
        ]);

        return redirect()->route('maintenances.index')
            ->with('success', 'Maintenance request created successfully.');
    }

    public function show(MaintenanceRequest $maintenance)
    {
        return view('maintenances.show', compact('maintenance'));
    }

    public function edit(MaintenanceRequest $maintenance)
    {
        $rooms = Room::all();
        $staff = User::whereIn('role', ['admin', 'manager', 'housekeeping'])->get();
        return view('maintenances.edit', compact('maintenance', 'rooms', 'staff'));
    }

    public function update(Request $request, MaintenanceRequest $maintenance)
    {
        $validator = Validator::make($request->all(), [
            'room_id'         => 'required|exists:rooms,id',
            'assigned_to'     => 'nullable|exists:users,id',
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'priority'        => 'required|in:low,medium,high,urgent',
            'status'          => 'required|in:pending,in_progress,completed,cancelled',
            'scheduled_date'  => 'nullable|date',
            'completed_date'  => 'nullable|date',
            'estimated_cost'  => 'nullable|numeric|min:0',
            'actual_cost'     => 'nullable|numeric|min:0',
            'resolution_notes'=> 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $maintenance->update($request->all());

        return redirect()->route('maintenances.index')
            ->with('success', 'Maintenance request updated successfully.');
    }

    public function destroy(MaintenanceRequest $maintenance)
    {
        $maintenance->delete();
        return redirect()->route('maintenances.index')
            ->with('success', 'Maintenance request deleted.');
    }

    // Quick status update (AJAX or direct)
    public function updateStatus(Request $request, MaintenanceRequest $maintenance)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled'
        ]);

        $maintenance->update(['status' => $request->status]);

        // If completed, set completed_date
        if ($request->status === 'completed') {
            $maintenance->update(['completed_date' => now()]);
        }

        return redirect()->route('maintenances.index')
            ->with('success', 'Status updated successfully.');
    }
}