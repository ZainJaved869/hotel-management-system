@extends('layouts.app')
@section('title', 'Guest Dashboard')

@section('content')
<div class="container-fluid px-0">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6 fw-bold text-white">👤 <span class="gold-text">Welcome, {{ Auth::user()->name }}</span></h1>
            <p class="text-white-50">Your personal hotel dashboard</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="btn btn-gold rounded-pill px-4">
            <i class="bi bi-plus-circle me-2"></i> Book a Room
        </a>
    </div>

    {{-- If no guest profile found --}}
    @if(!$guest)
        <div class="alert alert-warning bg-warning/20 border-0 text-warning rounded-3">
            <i class="bi bi-exclamation-triangle me-2"></i> 
            <strong>Guest profile not found.</strong> Please contact reception to link your account.
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="glass-card rounded-4 p-3 text-center">
                <div class="d-flex align-items-center justify-content-center mb-2">
                    <i class="bi bi-calendar-check fs-3 gold-text"></i>
                </div>
                <h6 class="text-white-50 small text-uppercase tracking-wider">Total Bookings</h6>
                <h3 class="gold-text fw-bold">{{ $guestStats['total'] }}</h3>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="glass-card rounded-4 p-3 text-center" style="border-color: rgba(40,167,69,0.3);">
                <div class="d-flex align-items-center justify-content-center mb-2">
                    <i class="bi bi-clock fs-3 text-success"></i>
                </div>
                <h6 class="text-white-50 small text-uppercase tracking-wider">Upcoming Stays</h6>
                <h3 class="text-success fw-bold">{{ $guestStats['upcoming'] }}</h3>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="glass-card rounded-4 p-3 text-center" style="border-color: rgba(108,117,125,0.3);">
                <div class="d-flex align-items-center justify-content-center mb-2">
                    <i class="bi bi-clock-history fs-3 text-secondary"></i>
                </div>
                <h6 class="text-white-50 small text-uppercase tracking-wider">Past Stays</h6>
                <h3 class="text-secondary fw-bold">{{ $guestStats['past'] }}</h3>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="glass-card rounded-4 p-3 text-center" style="border-color: rgba(220,53,69,0.3);">
                <div class="d-flex align-items-center justify-content-center mb-2">
                    <i class="bi bi-x-circle fs-3 text-danger"></i>
                </div>
                <h6 class="text-white-50 small text-uppercase tracking-wider">Cancelled</h6>
                <h3 class="text-danger fw-bold">{{ $guestStats['cancelled'] }}</h3>
            </div>
        </div>
    </div>

    {{-- Chart & Upcoming Stays --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="glass-card rounded-4 p-4">
                <h5 class="gold-text"><i class="bi bi-bar-chart-fill me-2"></i> Booking Activity</h5>
                @if(count($guestStats['monthly_labels']) > 0)
                    {{-- Chart container with small height --}}
                    <div style="max-height: 130px; width: 100%;">
                        <canvas id="bookingChart" style="width:100%; height:100px;"></canvas>
                    </div>
                @else
                    <p class="text-white-50 text-center py-4">No booking data yet.</p>
                @endif
            </div>
        </div>
        <div class="col-lg-5">
            <div class="glass-card rounded-4 p-4">
                <h5 class="gold-text"><i class="bi bi-calendar-check me-2"></i> Upcoming Stays</h5>
                @php
                    $upcomingBookings = $bookings->where('check_in', '>=', now())
                                    ->whereIn('status', ['confirmed', 'pending', 'checked_in'])
                                    ->sortBy('check_in');
                @endphp
                @if($upcomingBookings->count() > 0)
                    <div class="mt-3">
                        @foreach($upcomingBookings as $booking)
                            <div class="bg-white/5 rounded-3 p-3 mb-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong class="gold-text">Room {{ $booking->room->room_number ?? 'N/A' }}</strong>
                                        <small class="d-block text-white-50">
                                            {{ $booking->check_in->format('d M Y') }} – {{ $booking->check_out->format('d M Y') }}
                                        </small>
                                    </div>
                                    <span class="badge rounded-pill 
                                        @if($booking->status == 'confirmed') bg-success
                                        @elseif($booking->status == 'pending') bg-warning text-dark
                                        @elseif($booking->status == 'checked_in') bg-primary
                                        @else bg-secondary @endif">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-white-50 text-center py-3">No upcoming stays.</p>
                    <a href="{{ route('bookings.create') }}" class="btn btn-outline-gold w-100 rounded-pill">Book Now</a>
                @endif
            </div>
        </div>
    </div>

    {{-- Booking History & Guest Profile --}}
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="glass-card rounded-4 p-4">
                <h5 class="gold-text"><i class="bi bi-clock-history me-2"></i> Booking History</h5>
                @if($bookings->count() > 0)
                    <div class="table-responsive mt-3">
                        <table class="table table-dark table-hover table-sm">
                            <thead>
                                <tr><th class="text-white-50">Reference</th><th class="text-white-50">Room</th><th class="text-white-50">Check-in</th><th class="text-white-50">Check-out</th><th class="text-white-50">Status</th><th class="text-white-50">Total</th></tr>
                            </thead>
                            <tbody>
                                @foreach($bookings->take(10) as $booking)
                                    <tr>
                                        <td class="gold-text">{{ $booking->booking_reference }}</td>
                                        <td>{{ $booking->room->room_number ?? 'N/A' }}</td>
                                        <td>{{ $booking->check_in->format('d M Y') }}</td>
                                        <td>{{ $booking->check_out->format('d M Y') }}</td>
                                        <td>
                                            <span class="badge rounded-pill 
                                                @if($booking->status == 'confirmed' || $booking->status == 'checked_in') bg-success
                                                @elseif($booking->status == 'pending') bg-warning text-dark
                                                @elseif($booking->status == 'checked_out') bg-secondary
                                                @else bg-danger @endif">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        </td>
                                        <td>${{ number_format($booking->total_price, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if($bookings->count() > 10)
                            <p class="text-white-50 text-center small">Showing 10 of {{ $bookings->count() }} bookings.</p>
                        @endif
                    </div>
                @else
                    <p class="text-white-50 text-center py-4">No booking history yet.</p>
                    <div class="text-center">
                        <a href="{{ route('bookings.create') }}" class="btn btn-gold rounded-pill">Make Your First Booking</a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Guest Profile --}}
        <div class="col-lg-5">
            <div class="glass-card rounded-4 p-4">
                <h5 class="gold-text"><i class="bi bi-person-badge me-2"></i> Your Profile</h5>
                @if($guest)
                    <div class="mt-3">
                        <p><span class="text-white-50">Name:</span> <strong>{{ $guest->first_name }} {{ $guest->last_name }}</strong></p>
                        <p><span class="text-white-50">Email:</span> {{ $guest->email }}</p>
                        <p><span class="text-white-50">Phone:</span> {{ $guest->phone ?? 'Not set' }}</p>
                        <p><span class="text-white-50">VIP Status:</span> 
                            @if($guest->is_vip)
                                <span class="badge bg-gold text-dark">⭐ VIP</span>
                            @else
                                <span class="badge bg-secondary">Standard</span>
                            @endif
                        </p>
                        <hr style="border-color: rgba(212,175,55,0.15);">
                        <p><span class="text-white-50">Total Spent:</span> <strong class="gold-text">${{ number_format($guestStats['total_spent'], 2) }}</strong></p>
                        <p><span class="text-white-50">Loyalty Points:</span> <strong>{{ number_format($guestStats['total'] * 100) }}</strong></p>
                    </div>
                    <div class="d-grid gap-2 mt-3">
                        <a href="#" class="btn btn-outline-gold rounded-pill"><i class="bi bi-pencil me-2"></i> Edit Profile</a>
                        <a href="#" class="btn btn-outline-gold rounded-pill"><i class="bi bi-star me-2"></i> Loyalty Rewards</a>
                        <a href="{{ route('bookings.create') }}" class="btn btn-gold rounded-pill"><i class="bi bi-plus-circle me-2"></i> Book a Room</a>
                    </div>
                @else
                    <p class="text-white-50 text-center py-3">No guest profile found.</p>
                    <a href="#" class="btn btn-gold w-100 rounded-pill">Create Profile</a>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('bookingChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($guestStats['monthly_labels']),
                    datasets: [{
                        label: 'Bookings',
                        data: @json($guestStats['monthly_values']),
                        backgroundColor: 'rgba(212, 175, 55, 0.7)',
                        borderColor: '#D4AF37',
                        borderWidth: 1.5,
                        borderRadius: 4,
                        barPercentage: 0.6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { 
                            labels: { color: '#fff', font: { size: 10 } }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#fff', font: { size: 9 } },
                            grid: { color: 'rgba(255,255,255,0.05)' }
                        },
                        x: {
                            ticks: { color: '#fff', font: { size: 9 } },
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection