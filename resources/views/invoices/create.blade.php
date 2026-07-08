@extends('layouts.app')
@section('title', 'New Invoice')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-receipt me-2"></i> Create Invoice</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('invoices.store') }}">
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

                        {{-- Amount --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-currency-dollar gold-text me-2"></i>Amount</label>
                            <input type="number" step="0.01" name="amount" class="form-control form-control-gold" 
                                   placeholder="0.00" value="{{ old('amount') }}" required>
                        </div>

                        {{-- Tax --}}
                        <div class="col-md-4">
                            <label class="form-label text-white-75"><i class="bi bi-percent gold-text me-2"></i>Tax</label>
                            <input type="number" step="0.01" name="tax" class="form-control form-control-gold" 
                                   placeholder="0.00" value="{{ old('tax', 0) }}">
                        </div>

                        {{-- Discount --}}
                        <div class="col-md-4">
                            <label class="form-label text-white-75"><i class="bi bi-tag gold-text me-2"></i>Discount</label>
                            <input type="number" step="0.01" name="discount" class="form-control form-control-gold" 
                                   placeholder="0.00" value="{{ old('discount', 0) }}">
                        </div>

                        {{-- Total Payable --}}
                        <div class="col-md-4">
                            <label class="form-label text-white-75"><i class="bi bi-cash gold-text me-2"></i>Total Payable</label>
                            <input type="number" step="0.01" name="total_payable" class="form-control form-control-gold" 
                                   placeholder="0.00" value="{{ old('total_payable') }}" required>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-check-circle gold-text me-2"></i>Status</label>
                            <select name="status" class="form-select form-control-gold" required>
                                <option value="unpaid" {{ old('status')=='unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="paid" {{ old('status')=='paid' ? 'selected' : '' }}>Paid</option>
                                <option value="partial" {{ old('status')=='partial' ? 'selected' : '' }}>Partial</option>
                            </select>
                        </div>

                        {{-- Due Date --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-calendar-x gold-text me-2"></i>Due Date</label>
                            <input type="date" name="due_date" class="form-control form-control-gold" 
                                   value="{{ old('due_date', now()->addDays(7)->format('Y-m-d')) }}" required>
                        </div>

                        {{-- Notes --}}
                        <div class="col-12">
                            <label class="form-label text-white-75"><i class="bi bi-card-text gold-text me-2"></i>Notes</label>
                            <textarea name="notes" class="form-control form-control-gold" rows="2">{{ old('notes') }}</textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Create Invoice
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection