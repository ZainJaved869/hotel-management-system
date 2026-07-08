<?php
namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('booking');

        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('booking', function ($b) use ($search) {
                      $b->where('booking_reference', 'LIKE', "%{$search}%");
                  });
            });
        }

        $invoices = $query->latest()->paginate(15);
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $bookings = Booking::all();
        return view('invoices.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_id'    => 'required|exists:bookings,id',
            'amount'        => 'required|numeric|min:0',
            'tax'           => 'nullable|numeric|min:0',
            'discount'      => 'nullable|numeric|min:0',
            'total_payable' => 'required|numeric|min:0',
            'status'        => 'required|in:paid,unpaid,partial',
            'due_date'      => 'required|date',
            'notes'         => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $invoice = Invoice::create([
            'booking_id'    => $request->booking_id,
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'amount'        => $request->amount,
            'tax'           => $request->tax ?? 0,
            'discount'      => $request->discount ?? 0,
            'total_payable' => $request->total_payable,
            'status'        => $request->status,
            'due_date'      => $request->due_date,
            'notes'         => $request->notes,
        ]);

        return redirect()->route('invoices.index')
            ->with('success', "Invoice {$invoice->invoice_number} created successfully.");
    }

    public function show(Invoice $invoice)
    {
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $bookings = Booking::all();
        return view('invoices.edit', compact('invoice', 'bookings'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validator = Validator::make($request->all(), [
            'booking_id'    => 'required|exists:bookings,id',
            'amount'        => 'required|numeric|min:0',
            'tax'           => 'nullable|numeric|min:0',
            'discount'      => 'nullable|numeric|min:0',
            'total_payable' => 'required|numeric|min:0',
            'status'        => 'required|in:paid,unpaid,partial',
            'due_date'      => 'required|date',
            'notes'         => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $invoice->update($request->all());

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')
            ->with('success', 'Invoice deleted.');
    }

    // Optional: Generate invoice from a booking (AJAX or direct)
    public function generateFromBooking($bookingId)
    {
        $booking = Booking::findOrFail($bookingId);
        // Calculate total based on booking total_price, add tax etc.
        $amount = $booking->total_price;
        $tax = $amount * 0.10; // 10% tax example
        $total = $amount + $tax;

        $invoice = Invoice::create([
            'booking_id'    => $booking->id,
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'amount'        => $amount,
            'tax'           => $tax,
            'discount'      => 0,
            'total_payable' => $total,
            'status'        => 'unpaid',
            'due_date'      => now()->addDays(7),
            'notes'         => 'Generated from booking',
        ]);

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Invoice generated from booking.');
    }
}