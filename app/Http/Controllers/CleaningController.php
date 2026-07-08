<?php
namespace App\Http\Controllers;

use App\Models\Cleaning;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CleaningController extends Controller
{
    public function index(Request $request)
    {
        $query = Cleaning::with(['room', 'staff']);

        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('room', function ($r) use ($search) {
                    $r->where('room_number', 'LIKE', "%{$search}%");
                })->orWhereHas('staff', function ($u) use ($search) {
                    $u->where('name', 'LIKE', "%{$search}%");
                });
            });
        }

        $cleanings = $query->latest()->paginate(15);
        return view('cleanings.index', compact('cleanings'));
    }

    public function create()
    {
        $rooms = Room::all();
        $staff = User::where('role', 'housekeeping')->get();
        return view('cleanings.create', compact('rooms', 'staff'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_id'       => 'required|exists:rooms,id',
            'staff_id'      => 'nullable|exists:users,id',
            'cleaning_date' => 'required|date',
            'status'        => 'required|in:pending,in_progress,completed',
            'notes'         => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $cleaning = Cleaning::create($request->all());

        return redirect()->route('cleanings.index')
            ->with('success', 'Cleaning task created successfully.');
    }

    public function show(Cleaning $cleaning)
    {
        return view('cleanings.show', compact('cleaning'));
    }

    public function edit(Cleaning $cleaning)
    {
        $rooms = Room::all();
        $staff = User::where('role', 'housekeeping')->get();
        return view('cleanings.edit', compact('cleaning', 'rooms', 'staff'));
    }

    public function update(Request $request, Cleaning $cleaning)
    {
        $validator = Validator::make($request->all(), [
            'room_id'       => 'required|exists:rooms,id',
            'staff_id'      => 'nullable|exists:users,id',
            'cleaning_date' => 'required|date',
            'status'        => 'required|in:pending,in_progress,completed',
            'notes'         => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $cleaning->update($request->all());

        return redirect()->route('cleanings.index')
            ->with('success', 'Cleaning task updated successfully.');
    }

    public function destroy(Cleaning $cleaning)
    {
        $cleaning->delete();
        return redirect()->route('cleanings.index')
            ->with('success', 'Cleaning task deleted.');
    }
}