@extends('layouts.app')
@section('title', 'New Payment')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-cash me-2"></i> Record Payment</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('payments.store') }}">
                    @csrf
                    <div class="row g-3">
                        {{-- Booking --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-calendar-event gold-text me-2"></i>Booking</label>
                            <select name="booking_id" class="form-select form-control-gold" required>
                                <option value="">– Select booking –</option>
                                @foreach($bookings as $b)
                                    <option value="{{ $b->id }}" {{ old('booking_id')==$b->id ? 'selected' : '' }}>
                                        {{ $b->booking_reference }} – {{ $b->guest->first_name ?? '' }} {{ $b->guest->last_name ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Invoice --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-receipt gold-text me-2"></i>Invoice (optional)</label>
                            <select name="invoice_id" class="form-select form-control-gold">
                                <option value="">– Select invoice –</option>
                                @foreach($invoices as $inv)
                                    <option value="{{ $inv->id }}" {{ old('invoice_id')==$inv->id ? 'selected' : '' }}>
                                        {{ $inv->invoice_number }} – ${{ number_format($inv->total_payable, 2) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Amount --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-currency-dollar gold-text me-2"></i>Amount</label>
                            <input type="number" step="0.01" name="amount" class="form-control form-control-gold" 
                                   placeholder="0.00" value="{{ old('amount') }}" required>
                        </div>

                        {{-- Payment Method --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-credit-card gold-text me-2"></i>Payment Method</label>
                            <select name="payment_method" class="form-select form-control-gold" required>
                                <option value="cash" {{ old('payment_method')=='cash' ? 'selected' : '' }}>Cash</option>
                                <option value="credit_card" {{ old('payment_method')=='credit_card' ? 'selected' : '' }}>Credit Card</option>
                                <option value="debit_card" {{ old('payment_method')=='debit_card' ? 'selected' : '' }}>Debit Card</option>
                                <option value="bank_transfer" {{ old('payment_method')=='bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                <option value="online" {{ old('payment_method')=='online' ? 'selected' : '' }}>Online</option>
                            </select>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-check-circle gold-text me-2"></i>Status</label>
                            <select name="status" class="form-select form-control-gold" required>
                                <option value="pending" {{ old('status')=='pending' ? 'selected' : '' }}>Pending</option>
                                <option value="completed" {{ old('status')=='completed' ? 'selected' : '' }}>Completed</option>
                                <option value="failed" {{ old('status')=='failed' ? 'selected' : '' }}>Failed</option>
                                <option value="refunded" {{ old('status')=='refunded' ? 'selected' : '' }}>Refunded</option>
                            </select>
                        </div>

                        {{-- Payment Date --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-calendar gold-text me-2"></i>Payment Date</label>
                            <input type="date" name="payment_date" class="form-control form-control-gold" 
                                   value="{{ old('payment_date', now()->format('Y-m-d')) }}" required>
                        </div>

                        {{-- Notes --}}
                        <div class="col-12">
                            <label class="form-label text-white-75"><i class="bi bi-card-text gold-text me-2"></i>Notes</label>
                            <textarea name="notes" class="form-control form-control-gold" rows="2">{{ old('notes') }}</textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Record Payment
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection