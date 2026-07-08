@extends('layouts.app')
@section('title', 'Edit Check‑Out')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-pencil-square me-2"></i> Edit Check‑Out</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('check-outs.update', $checkOut) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-calendar-event gold-text me-2"></i>Booking</label>
                            <select name="booking_id" class="form-select form-control-gold" required>
                                @foreach($bookings as $b)
                                    <option value="{{ $b->id }}" {{ old('booking_id', $checkOut->booking_id)==$b->id ? 'selected' : '' }}>
                                        {{ $b->booking_reference }} – {{ $b->guest->first_name ?? '' }} {{ $b->guest->last_name ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-clock gold-text me-2"></i>Check‑out Time</label>
                            <input type="datetime-local" name="check_out_time" class="form-control form-control-gold" 
                                   value="{{ old('check_out_time', $checkOut->check_out_time->format('Y-m-d\TH:i')) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white-75">Extra Charges</label>
                            <input type="number" step="0.01" name="extra_charges" class="form-control form-control-gold" 
                                   value="{{ old('extra_charges', $checkOut->extra_charges) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white-75">Discount</label>
                            <input type="number" step="0.01" name="discount" class="form-control form-control-gold" 
                                   value="{{ old('discount', $checkOut->discount) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white-75">Refund</label>
                            <input type="number" step="0.01" name="refund" class="form-control form-control-gold" 
                                   value="{{ old('refund', $checkOut->refund) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white-75">Total Payable</label>
                            <input type="number" step="0.01" name="total_payable" class="form-control form-control-gold" 
                                   value="{{ old('total_payable', $checkOut->total_payable) }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-white-75">Notes</label>
                            <textarea name="notes" class="form-control form-control-gold" rows="2">{{ old('notes', $checkOut->notes) }}</textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Update
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection