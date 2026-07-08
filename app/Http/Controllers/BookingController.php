<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    /**
     * Display a listing of bookings.
     */
  public function index(Request $request)
{
    $query = Booking::with(['room', 'guest']);

    // Search functionality
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('booking_reference', 'LIKE', "%{$search}%")
              ->orWhereHas('guest', function ($g) use ($search) {
                  $g->where('first_name', 'LIKE', "%{$search}%")
                    ->orWhere('last_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
              })
              ->orWhereHas('room', function ($r) use ($search) {
                  $r->where('room_number', 'LIKE', "%{$search}%");
              });
        });
    }

    $bookings = $query->latest()->paginate(15);
    return view('bookings.index', compact('bookings'));
}

    /**
     * Show the form for creating a new booking.
     */
    public function create()
    {
        // For guest users, auto-select their guest profile
        $user = Auth::user();
        $guest = Guest::where('email', $user->email)->first();
        $rooms = Room::where('status', 'available')->get();
        $guests = Guest::all();

        return view('bookings.create', compact('rooms', 'guests', 'guest'));
    }

    /**
     * Store a newly created booking.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_id'   => 'required|exists:rooms,id',
            'guest_id'  => 'required|exists:guests,id',
            'check_in'  => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'total_price' => 'required|numeric|min:0',
            'notes'     => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Generate a unique booking reference
        $reference = 'BKG-' . strtoupper(uniqid());

        // Create the booking
        $booking = Booking::create([
            'room_id'   => $request->room_id,
            'guest_id'  => $request->guest_id,
            'check_in'  => $request->check_in,
            'check_out' => $request->check_out,
            'status'    => 'pending',
            'total_price' => $request->total_price,
            'booking_reference' => $reference,
            'notes'     => $request->notes,
        ]);

        // Update room status to 'reserved'
        $room = Room::find($request->room_id);
        $room->update(['status' => 'reserved']);

        return redirect()->route('bookings.index')
            ->with('success', "Booking created successfully! Reference: {$reference}");
    }

    /**
     * Display the specified booking.
     */
    public function show(Booking $booking)
    {
        return view('bookings.show', compact('booking'));
    }

    /**
     * Show the form for editing the specified booking.
     */
    public function edit(Booking $booking)
    {
        $rooms = Room::all();
        $guests = Guest::all();
        return view('bookings.edit', compact('booking', 'rooms', 'guests'));
    }

    /**
     * Update the specified booking.
     */
    public function update(Request $request, Booking $booking)
    {
        $validator = Validator::make($request->all(), [
            'room_id'   => 'required|exists:rooms,id',
            'guest_id'  => 'required|exists:guests,id',
            'check_in'  => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'status'    => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
            'total_price' => 'required|numeric|min:0',
            'notes'     => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $booking->update($request->all());

        return redirect()->route('bookings.index')
            ->with('success', 'Booking updated successfully!');
    }

    /**
     * Remove the specified booking.
     */
    public function destroy(Booking $booking)
    {
        // If booking is cancelled, free the room
        if ($booking->room) {
            $booking->room->update(['status' => 'available']);
        }
        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', 'Booking deleted.');
    }
}