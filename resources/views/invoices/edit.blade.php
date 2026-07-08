@extends('layouts.app')
@section('title', 'Edit Invoice')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-pencil-square me-2"></i> Edit Invoice</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('invoices.update', $invoice) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Booking</label>
                            <select name="booking_id" class="form-select form-control-gold" required>
                                @foreach($bookings as $b)
                                    <option value="{{ $b->id }}" {{ old('booking_id', $invoice->booking_id)==$b->id ? 'selected' : '' }}>
                                        {{ $b->booking_reference }} – {{ $b->guest->first_name ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white-75">Amount</label>
                            <input type="number" step="0.01" name="amount" class="form-control form-control-gold" 
                                   value="{{ old('amount', $invoice->amount) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white-75">Tax</label>
                            <input type="number" step="0.01" name="tax" class="form-control form-control-gold" 
                                   value="{{ old('tax', $invoice->tax) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white-75">Discount</label>
                            <input type="number" step="0.01" name="discount" class="form-control form-control-gold" 
                                   value="{{ old('discount', $invoice->discount) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white-75">Total Payable</label>
                            <input type="number" step="0.01" name="total_payable" class="form-control form-control-gold" 
                                   value="{{ old('total_payable', $invoice->total_payable) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white-75">Status</label>
                            <select name="status" class="form-select form-control-gold" required>
                                <option value="unpaid" {{ old('status', $invoice->status)=='unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="paid" {{ old('status', $invoice->status)=='paid' ? 'selected' : '' }}>Paid</option>
                                <option value="partial" {{ old('status', $invoice->status)=='partial' ? 'selected' : '' }}>Partial</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white-75">Due Date</label>
                            <input type="date" name="due_date" class="form-control form-control-gold" 
                                   value="{{ old('due_date', $invoice->due_date->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-white-75">Notes</label>
                            <textarea name="notes" class="form-control form-control-gold" rows="2">{{ old('notes', $invoice->notes) }}</textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Update Invoice
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection