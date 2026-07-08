<?php
namespace App\Http\Controllers;

use App\Models\CheckOut;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CheckOutController extends Controller
{
   public function index(Request $request)
{
    $query = CheckOut::with(['booking', 'room', 'guest']);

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

    $checkOuts = $query->latest()->paginate(15);
    return view('check_outs.index', compact('checkOuts'));
}

    public function create()
    {
        // Bookings that are currently checked in
        $bookings = Booking::where('status', 'checked_in')->get();
        return view('check_outs.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_id'     => 'required|exists:bookings,id',
            'check_out_time' => 'required|date',
            'extra_charges'  => 'nullable|numeric|min:0',
            'discount'       => 'nullable|numeric|min:0',
            'refund'         => 'nullable|numeric|min:0',
            'total_payable'  => 'required|numeric|min:0',
            'notes'          => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $booking = Booking::with(['room', 'guest'])->find($request->booking_id);

        if (!$booking || !$booking->room || !$booking->guest) {
            return redirect()->back()
                ->withErrors(['booking_id' => 'Invalid booking.'])
                ->withInput();
        }

        if ($booking->status !== 'checked_in') {
            return redirect()->back()
                ->withErrors(['booking_id' => 'This booking is not checked in.'])
                ->withInput();
        }

        // Create check-out record
        $checkOut = CheckOut::create([
            'booking_id'     => $booking->id,
            'room_id'        => $booking->room->id,
            'guest_id'       => $booking->guest->id,
            'check_out_time' => $request->check_out_time,
            'extra_charges'  => $request->extra_charges ?? 0,
            'discount'       => $request->discount ?? 0,
            'refund'         => $request->refund ?? 0,
            'total_payable'  => $request->total_payable,
            'notes'          => $request->notes,
        ]);

        // Update booking status to 'checked_out'
        $booking->update(['status' => 'checked_out']);

        // Update room status to 'available'
        $booking->room->update(['status' => 'available']);

        // Optionally generate an invoice (or update existing)
        // For simplicity, we can create an invoice record here
        Invoice::create([
            'booking_id'     => $booking->id,
            'invoice_number' => 'INV-' . strtoupper(uniqid()),
            'amount'         => $checkOut->total_payable,
            'tax'            => 0, // can be calculated later
            'discount'       => $checkOut->discount,
            'total_payable'  => $checkOut->total_payable,
            'status'         => 'paid', // or 'unpaid'
            'due_date'       => now()->addDays(7),
        ]);

        return redirect()->route('check-outs.index')
            ->with('success', 'Guest checked out successfully!');
    }

    public function show(CheckOut $checkOut)
    {
        return view('check_outs.show', compact('checkOut'));
    }

    public function edit(CheckOut $checkOut)
    {
        $bookings = Booking::all();
        return view('check_outs.edit', compact('checkOut', 'bookings'));
    }

    public function update(Request $request, CheckOut $checkOut)
    {
        $validator = Validator::make($request->all(), [
            'booking_id'     => 'required|exists:bookings,id',
            'check_out_time' => 'required|date',
            'extra_charges'  => 'nullable|numeric|min:0',
            'discount'       => 'nullable|numeric|min:0',
            'refund'         => 'nullable|numeric|min:0',
            'total_payable'  => 'required|numeric|min:0',
            'notes'          => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $checkOut->update($request->all());

        return redirect()->route('check-outs.index')
            ->with('success', 'Check-out updated successfully!');
    }

    public function destroy(CheckOut $checkOut)
    {
        $checkOut->delete();
        return redirect()->route('check-outs.index')
            ->with('success', 'Check-out deleted.');
    }
}