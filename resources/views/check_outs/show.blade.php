@extends('layouts.app')
@section('title', 'Check‑Out Details')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2 premium-font gold-text"><i class="bi bi-box-arrow-right me-2"></i> Check‑Out Details</h1>
                    <a href="{{ route('check-outs.index') }}" class="btn btn-outline-gold btn-sm rounded-pill"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <hr style="border-color: rgba(212,175,55,0.3);">

                <div class="row">
                    <div class="col-md-6">
                        <p><span class="text-white-50">Guest:</span> {{ $checkOut->guest->first_name ?? 'N/A' }} {{ $checkOut->guest->last_name ?? '' }}</p>
                        <p><span class="text-white-50">Room:</span> {{ $checkOut->room->room_number ?? 'N/A' }}</p>
                        <p><span class="text-white-50">Booking Ref:</span> {{ $checkOut->booking->booking_reference ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><span class="text-white-50">Check‑out Time:</span> {{ $checkOut->check_out_time->format('d M Y H:i') }}</p>
                        <p><span class="text-white-50">Extra Charges:</span> ${{ number_format($checkOut->extra_charges, 2) }}</p>
                        <p><span class="text-white-50">Discount:</span> ${{ number_format($checkOut->discount, 2) }}</p>
                        <p><span class="text-white-50">Refund:</span> ${{ number_format($checkOut->refund, 2) }}</p>
                        <p><span class="text-white-50">Total Payable:</span> <strong class="gold-text">${{ number_format($checkOut->total_payable, 2) }}</strong></p>
                        <p><span class="text-white-50">Notes:</span> {{ $checkOut->notes ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection