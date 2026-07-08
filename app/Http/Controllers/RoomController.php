<?php
namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    /**
     * Display a listing of rooms.
     */
    public function index()
    {
        $rooms = Room::active()->latest()->paginate(10);
        return view('rooms.index', compact('rooms'));
    }

    /**
     * Show the form for creating a new room.
     */
    public function create()
    {
        $statuses = Room::getStatuses();
        return view('rooms.create', compact('statuses'));
    }

    /**
     * Store a newly created room.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_number' => 'required|string|unique:rooms',
            'room_type' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'floor' => 'required|integer|min:0',
            'bed_type' => 'required|string|max:100',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,occupied,reserved,maintenance,cleaning',
            'amenities' => 'nullable|string',  // accepts a comma-separated string
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Convert amenities from comma-separated string to array
        $amenities = $request->has('amenities') && !empty($request->amenities)
            ? array_map('trim', explode(',', $request->amenities))
            : [];

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('rooms', 'public');
        }

        $room = Room::create([
            'room_number' => $request->room_number,
            'room_type' => $request->room_type,
            'category' => $request->category,
            'floor' => $request->floor,
            'bed_type' => $request->bed_type,
            'price_per_night' => $request->price_per_night,
            'capacity' => $request->capacity,
            'status' => $request->status,
            'amenities' => $amenities,  // stored as JSON array
            'description' => $request->description,
            'image' => $imagePath,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room created successfully!');
    }

    /**
     * Display the specified room.
     */
    public function show(Room $room)
    {
        return view('rooms.show', compact('room'));
    }

    /**
     * Show the form for editing the specified room.
     */
    public function edit(Room $room)
    {
        $statuses = Room::getStatuses();
        return view('rooms.edit', compact('room', 'statuses'));
    }

    /**
     * Update the specified room.
     */
    public function update(Request $request, Room $room)
    {
        $validator = Validator::make($request->all(), [
            'room_number' => 'required|string|unique:rooms,room_number,'.$room->id,
            'room_type' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'floor' => 'required|integer|min:0',
            'bed_type' => 'required|string|max:100',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,occupied,reserved,maintenance,cleaning',
            'amenities' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Convert amenities from comma-separated string to array
        $amenities = $request->has('amenities') && !empty($request->amenities)
            ? array_map('trim', explode(',', $request->amenities))
            : [];

        // Handle image upload
        if ($request->hasFile('image')) {
            if ($room->image) {
                Storage::disk('public')->delete($room->image);
            }
            $imagePath = $request->file('image')->store('rooms', 'public');
            $room->image = $imagePath;
        }

        $room->update([
            'room_number' => $request->room_number,
            'room_type' => $request->room_type,
            'category' => $request->category,
            'floor' => $request->floor,
            'bed_type' => $request->bed_type,
            'price_per_night' => $request->price_per_night,
            'capacity' => $request->capacity,
            'status' => $request->status,
            'amenities' => $amenities,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room updated successfully!');
    }

    /**
     * Remove the specified room.
     */
    public function destroy(Room $room)
    {
        if ($room->image) {
            Storage::disk('public')->delete($room->image);
        }
        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully!');
    }

    /**
     * Update room status (AJAX)
     */
    public function updateStatus(Request $request, Room $room)
    {
        $request->validate([
            'status' => 'required|in:available,occupied,reserved,maintenance,cleaning'
        ]);

        $room->update(['status' => $request->status]);

        return response()->json(['success' => true, 'message' => 'Status updated!']);
    }

    /**
     * Search rooms (AJAX)
     */
    public function search(Request $request)
    {
        $query = $request->get('query');
        $rooms = Room::where('room_number', 'LIKE', "%{$query}%")
                    ->orWhere('room_type', 'LIKE', "%{$query}%")
                    ->active()
                    ->get();

        return response()->json($rooms);
    }
}