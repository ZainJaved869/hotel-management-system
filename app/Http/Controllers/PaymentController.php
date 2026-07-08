<?php
namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['booking', 'invoice']);

        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transaction_id', 'LIKE', "%{$search}%")
                  ->orWhereHas('booking', function ($b) use ($search) {
                      $b->where('booking_reference', 'LIKE', "%{$search}%");
                  });
            });
        }

        $payments = $query->latest()->paginate(15);
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $bookings = Booking::all();
        $invoices = Invoice::all();
        return view('payments.create', compact('bookings', 'invoices'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_id'     => 'required|exists:bookings,id',
            'invoice_id'     => 'nullable|exists:invoices,id',
            'amount'         => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,credit_card,debit_card,bank_transfer,online',
            'status'         => 'required|in:pending,completed,failed,refunded',
            'payment_date'   => 'required|date',
            'notes'          => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $payment = Payment::create([
            'booking_id'     => $request->booking_id,
            'invoice_id'     => $request->invoice_id,
            'transaction_id' => Payment::generateTransactionId(),
            'amount'         => $request->amount,
            'payment_method' => $request->payment_method,
            'status'         => $request->status,
            'payment_date'   => $request->payment_date,
            'notes'          => $request->notes,
        ]);

        // Optionally update invoice status if payment is completed
        if ($payment->status === 'completed' && $payment->invoice) {
            $invoice = $payment->invoice;
            // Check if the invoice total is fully paid
            $totalPaid = Payment::where('invoice_id', $invoice->id)
                                ->where('status', 'completed')
                                ->sum('amount');
            if ($totalPaid >= $invoice->total_payable) {
                $invoice->update(['status' => 'paid']);
            } else {
                $invoice->update(['status' => 'partial']);
            }
        }

        return redirect()->route('payments.index')
            ->with('success', "Payment {$payment->transaction_id} recorded successfully.");
    }

    public function show(Payment $payment)
    {
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $bookings = Booking::all();
        $invoices = Invoice::all();
        return view('payments.edit', compact('payment', 'bookings', 'invoices'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validator = Validator::make($request->all(), [
            'booking_id'     => 'required|exists:bookings,id',
            'invoice_id'     => 'nullable|exists:invoices,id',
            'amount'         => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,credit_card,debit_card,bank_transfer,online',
            'status'         => 'required|in:pending,completed,failed,refunded',
            'payment_date'   => 'required|date',
            'notes'          => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $payment->update($request->all());

        // Update invoice status if needed
        if ($payment->invoice) {
            $invoice = $payment->invoice;
            $totalPaid = Payment::where('invoice_id', $invoice->id)
                                ->where('status', 'completed')
                                ->sum('amount');
            if ($totalPaid >= $invoice->total_payable) {
                $invoice->update(['status' => 'paid']);
            } else {
                $invoice->update(['status' => 'partial']);
            }
        }

        return redirect()->route('payments.index')
            ->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')
            ->with('success', 'Payment deleted.');
    }
}