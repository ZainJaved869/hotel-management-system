@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-0">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6 fw-bold text-white">🏨 <span class="gold-text">Dashboard</span></h1>
            <p class="text-white-50">Welcome, {{ Auth::user()->name }} – here’s what’s happening.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('bookings.create') }}" class="btn btn-gold rounded-pill px-4">
                <i class="bi bi-plus-circle me-2"></i>New Booking
            </a>
            <a href="{{ route('rooms.create') }}" class="btn btn-outline-gold rounded-pill px-4">
                <i class="bi bi-door-open me-2"></i>Add Room
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="glass-card rounded-4 p-3 text-center">
                <h6 class="text-white-50 small text-uppercase tracking-wider">Rooms</h6>
                <h3 class="gold-text fw-bold">{{ $roomStats['total'] }}</h3>
                <small class="text-white-50">{{ $roomStats['available'] }} available</small>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="glass-card rounded-4 p-3 text-center" style="border-color: rgba(40,167,69,0.3);">
                <h6 class="text-white-50 small text-uppercase tracking-wider">Bookings</h6>
                <h3 class="text-success fw-bold">{{ $totalBookings }}</h3>
                <small class="text-white-50">total</small>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="glass-card rounded-4 p-3 text-center" style="border-color: rgba(23,162,184,0.3);">
                <h6 class="text-white-50 small text-uppercase tracking-wider">Guests</h6>
                <h3 class="text-info fw-bold">{{ $totalGuests }}</h3>
                <small class="text-white-50">registered</small>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="glass-card rounded-4 p-3 text-center" style="border-color: rgba(255,193,7,0.3);">
                <h6 class="text-white-50 small text-uppercase tracking-wider">Revenue</h6>
                <h3 class="text-warning fw-bold">${{ number_format($totalRevenue, 0) }}</h3>
                <small class="text-white-50">paid invoices</small>
            </div>
        </div>
    </div>

    {{-- Chart & Recent Bookings --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="glass-card rounded-4 p-4">
                <h5 class="gold-text"><i class="bi bi-pie-chart-fill me-2"></i> Room Status</h5>
                <canvas id="roomChart" height="200"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="glass-card rounded-4 p-4">
                <h5 class="gold-text"><i class="bi bi-clock-history me-2"></i> Recent Bookings</h5>
                @if($recentBookings->count())
                    <div class="table-responsive">
                        <table class="table table-dark table-hover table-sm">
                            <thead>
                                <tr><th>Guest</th><th>Room</th><th>Check‑in</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                @foreach($recentBookings as $b)
                                <tr>
                                    <td>{{ $b->guest->first_name ?? 'N/A' }}</td>
                                    <td>{{ $b->room->room_number ?? 'N/A' }}</td>
                                    <td>{{ $b->check_in->format('d M') }}</td>
                                    <td>
                                        <span class="badge rounded-pill 
                                            @if($b->status == 'confirmed') bg-success
                                            @elseif($b->status == 'pending') bg-warning text-dark
                                            @elseif($b->status == 'checked_in') bg-primary
                                            @elseif($b->status == 'checked_out') bg-secondary
                                            @else bg-danger @endif">
                                            {{ ucfirst($b->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <a href="{{ route('bookings.index') }}" class="btn btn-outline-gold btn-sm w-100">View All</a>
                @else
                    <p class="text-white-50 text-center py-3">No bookings yet. <a href="{{ route('bookings.create') }}" class="gold-link">Create one</a></p>
                @endif
            </div>
        </div>
    </div>

    {{-- Recent Guests & Quick Actions --}}
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="glass-card rounded-4 p-4">
                <h5 class="gold-text"><i class="bi bi-people me-2"></i> Recent Guests</h5>
                @if($recentGuests->count())
                    <ul class="list-group list-group-flush bg-transparent">
                        @foreach($recentGuests as $g)
                        <li class="list-group-item bg-transparent text-white-50 d-flex justify-content-between align-items-center border-0 px-0">
                            <span>{{ $g->first_name }} {{ $g->last_name }}</span>
                            <span class="badge bg-gold text-dark">{{ $g->email }}</span>
                        </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('guests.index') }}" class="btn btn-outline-gold btn-sm w-100">View All</a>
                @else
                    <p class="text-white-50 text-center py-3">No guests yet. <a href="{{ route('guests.create') }}" class="gold-link">Add one</a></p>
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <div class="glass-card rounded-4 p-4">
                <h5 class="gold-text"><i class="bi bi-lightning-fill me-2"></i> Quick Actions</h5>
                <div class="d-grid gap-2 mt-2">
                    <a href="{{ route('bookings.create') }}" class="btn btn-outline-gold"><i class="bi bi-calendar-plus me-2"></i> New Booking</a>
                    <a href="{{ route('rooms.create') }}" class="btn btn-outline-gold"><i class="bi bi-door-open me-2"></i> Add Room</a>
                    <a href="{{ route('guests.create') }}" class="btn btn-outline-gold"><i class="bi bi-person-plus me-2"></i> Add Guest</a>
                    <a href="{{ route('invoices.index') }}" class="btn btn-outline-gold"><i class="bi bi-receipt me-2"></i> View Invoices</a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('roomChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Available', 'Occupied', 'Reserved', 'Maintenance', 'Cleaning'],
                datasets: [{
                    data: [
                        {{ $roomStats['available'] }},
                        {{ $roomStats['occupied'] }},
                        {{ $roomStats['reserved'] }},
                        {{ $roomStats['maintenance'] }},
                        {{ $roomStats['cleaning'] }}
                    ],
                    backgroundColor: ['#28a745', '#dc3545', '#ffc107', '#6c757d', '#17a2b8'],
                    borderColor: '#0a0a0a',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { labels: { color: '#fff' } }
                }
            }
        });
    });
</script>
@endpush
@endsection