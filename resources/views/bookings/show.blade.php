@extends('layouts.app')
@section('title', 'Booking Details')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2 premium-font gold-text"><i class="bi bi-receipt me-2"></i> Booking #{{ $booking->booking_reference }}</h1>
                    <a href="{{ route('bookings.index') }}" class="btn btn-outline-gold btn-sm rounded-pill"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <hr style="border-color: rgba(212,175,55,0.3);">
                <div class="row">
                    <div class="col-md-6">
                        <p><span class="text-white-50">Guest:</span> {{ $booking->guest->first_name ?? 'N/A' }} {{ $booking->guest->last_name ?? '' }}</p>
                        <p><span class="text-white-50">Room:</span> {{ $booking->room->room_number ?? 'N/A' }} ({{ $booking->room->room_type ?? '' }})</p>
                        <p><span class="text-white-50">Check‑in:</span> {{ $booking->check_in->format('d M Y') }}</p>
                        <p><span class="text-white-50">Check‑out:</span> {{ $booking->check_out->format('d M Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><span class="text-white-50">Status:</span> <span class="badge bg-{{ $booking->status=='confirmed'?'success':($booking->status=='pending'?'warning':'secondary') }}">{{ ucfirst($booking->status) }}</span></p>
                        <p><span class="text-white-50">Total Price:</span> <strong class="gold-text">${{ number_format($booking->total_price, 2) }}</strong></p>
                        <p><span class="text-white-50">Notes:</span> {{ $booking->notes ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection