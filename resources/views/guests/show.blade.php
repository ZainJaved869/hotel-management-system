@extends('layouts.app')
@section('title', 'Guest Details')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2 premium-font gold-text"><i class="bi bi-person-badge me-2"></i> {{ $guest->first_name }} {{ $guest->last_name }}</h1>
                    <a href="{{ route('guests.index') }}" class="btn btn-outline-gold btn-sm rounded-pill"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <hr style="border-color: rgba(212,175,55,0.3);">
                <div class="row">
                    <div class="col-md-6">
                        <p><span class="text-white-50">Email:</span> {{ $guest->email }}</p>
                        <p><span class="text-white-50">Phone:</span> {{ $guest->phone ?? '—' }}</p>
                        <p><span class="text-white-50">National ID:</span> {{ $guest->national_id ?? '—' }}</p>
                        <p><span class="text-white-50">VIP:</span> {!! $guest->is_vip ? '⭐ Yes' : 'No' !!}</p>
                    </div>
                    <div class="col-md-6">
                        <p><span class="text-white-50">Address:</span> {{ $guest->address ?? '—' }}</p>
                        <p><span class="text-white-50">Emergency Contact:</span> {{ $guest->emergency_contact ?? '—' }}</p>
                        <p><span class="text-white-50">Notes:</span> {{ $guest->notes ?? '—' }}</p>
                    </div>
                </div>
                <div class="mt-3">
                    <h5 class="gold-text">Booking History</h5>
                    @if($guest->bookings->count() > 0)
                        <ul class="list-group list-group-flush bg-transparent">
                            @foreach($guest->bookings as $booking)
                                <li class="list-group-item bg-transparent text-white-50 border-0">
                                    <a href="{{ route('bookings.show', $booking) }}" class="gold-link">{{ $booking->booking_reference }}</a>
                                    – {{ $booking->check_in->format('d M Y') }} to {{ $booking->check_out->format('d M Y') }}
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-white-50">No bookings yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection