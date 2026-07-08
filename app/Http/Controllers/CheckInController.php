<?php
namespace App\Http\Controllers;

use App\Models\CheckIn;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CheckInController extends Controller
{
   public function index(Request $request)
{
    $query = CheckIn::with(['booking', 'room', 'guest']);

    // Search functionality
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->whereHas('guest', function ($g) use ($search) {
                $g->where('first_name', 'LIKE', "%{$search}%")
                  ->orWhere('last_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            })->orWhereHas('room', function ($r) use ($search) {
                $r->where('room_number', 'LIKE', "%{$search}%");
            })->orWhereHas('booking', function ($b) use ($search) {
                $b->where('booking_reference', 'LIKE', "%{$search}%");
            });
        });
    }

    $checkIns = $query->latest()->paginate(15);
    return view('check_ins.index', compact('checkIns'));
}

   public function create()
{
    $bookings = Booking::whereIn('status', ['pending', 'confirmed'])->get();
    return view('check_ins.create', compact('bookings'));
}

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_id' => 'required|exists:bookings,id',
            'check_in_time' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $booking = Booking::findOrFail($request->booking_id);
        $room = $booking->room;
        $guest = $booking->guest;

        // Create check-in record
        $checkIn = CheckIn::create([
            'booking_id' => $booking->id,
            'room_id' => $room->id,
            'guest_id' => $guest->id,
            'check_in_time' => $request->check_in_time,
            'notes' => $request->notes,
        ]);

        // Update booking status to 'checked_in'
        $booking->update(['status' => 'checked_in']);

        // Update room status to 'occupied'
        $room->update(['status' => 'occupied']);

        return redirect()->route('check-ins.index')
            ->with('success', 'Guest checked in successfully!');
    }

    public function show(CheckIn $checkIn)
    {
        return view('check_ins.show', compact('checkIn'));
    }

    public function edit(CheckIn $checkIn)
    {
        $bookings = Booking::all();
        return view('check_ins.edit', compact('checkIn', 'bookings'));
    }

    public function update(Request $request, CheckIn $checkIn)
    {
        $validator = Validator::make($request->all(), [
            'booking_id' => 'required|exists:bookings,id',
            'check_in_time' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $checkIn->update($request->all());

        return redirect()->route('check-ins.index')
            ->with('success', 'Check-in updated successfully!');
    }

    public function destroy(CheckIn $checkIn)
    {
        // Optionally revert booking and room status (or not – depends on business logic)
        // We'll just delete the record.
        $checkIn->delete();
        return redirect()->route('check-ins.index')
            ->with('success', 'Check-in deleted.');
    }
}