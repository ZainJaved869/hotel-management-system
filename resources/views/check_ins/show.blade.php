@extends('layouts.app')
@section('title', 'Check‑In Details')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2 premium-font gold-text"><i class="bi bi-check2-square me-2"></i> Check‑In Details</h1>
                    <a href="{{ route('check-ins.index') }}" class="btn btn-outline-gold btn-sm rounded-pill"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <hr style="border-color: rgba(212,175,55,0.3);">

                <div class="row">
                    <div class="col-md-6">
                        <p><span class="text-white-50">Guest:</span> {{ $checkIn->guest->first_name ?? 'N/A' }} {{ $checkIn->guest->last_name ?? '' }}</p>
                        <p><span class="text-white-50">Room:</span> {{ $checkIn->room->room_number ?? 'N/A' }} ({{ $checkIn->room->room_type ?? '' }})</p>
                        <p><span class="text-white-50">Booking Ref:</span> {{ $checkIn->booking->booking_reference ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><span class="text-white-50">Check‑in Time:</span> {{ $checkIn->check_in_time->format('d M Y H:i') }}</p>
                        <p><span class="text-white-50">Notes:</span> {{ $checkIn->notes ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection