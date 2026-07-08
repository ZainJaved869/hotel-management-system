@extends('layouts.app')
@section('title', 'Reports Dashboard')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">📊 Reports Dashboard</h1>
        <div>
            <a href="{{ route('reports.revenue') }}" class="btn btn-outline-gold btn-sm me-2">Revenue</a>
            <a href="{{ route('reports.occupancy') }}" class="btn btn-outline-gold btn-sm me-2">Occupancy</a>
            <a href="{{ route('reports.bookings') }}" class="btn btn-outline-gold btn-sm me-2">Bookings</a>
            <a href="{{ route('reports.guests') }}" class="btn btn-outline-gold btn-sm me-2">Guests</a>
            <a href="{{ route('reports.rooms') }}" class="btn btn-outline-gold btn-sm">Rooms</a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="glass-card rounded-4 p-3 text-center">
                <h6 class="text-white-50 small">Total Rooms</h6>
                <h3 class="gold-text fw-bold">{{ $stats['total_rooms'] }}</h3>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="glass-card rounded-4 p-3 text-center" style="border-color: rgba(40,167,69,0.3);">
                <h6 class="text-white-50 small">Available</h6>
                <h3 class="text-success fw-bold">{{ $stats['available_rooms'] }}</h3>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="glass-card rounded-4 p-3 text-center" style="border-color: rgba(220,53,69,0.3);">
                <h6 class="text-white-50 small">Occupied</h6>
                <h3 class="text-danger fw-bold">{{ $stats['occupied_rooms'] }}</h3>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="glass-card rounded-4 p-3 text-center" style="border-color: rgba(255,193,7,0.3);">
                <h6 class="text-white-50 small">Revenue</h6>
                <h3 class="text-warning fw-bold">${{ number_format($stats['total_revenue'], 2) }}</h3>
            </div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="glass-card rounded-4 p-4">
                <h5 class="gold-text"><i class="bi bi-bar-chart me-2"></i> Monthly Bookings ({{ date('Y') }})</h5>
                <canvas id="bookingsChart" height="200"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="glass-card rounded-4 p-4">
                <h5 class="gold-text"><i class="bi bi-cash-stack me-2"></i> Monthly Revenue ({{ date('Y') }})</h5>
                <canvas id="revenueChart" height="200"></canvas>
            </div>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="row g-4 mt-2">
        <div class="col-6 col-lg-3">
            <a href="{{ route('reports.revenue') }}" class="text-decoration-none">
                <div class="glass-card rounded-4 p-3 text-center">
                    <i class="bi bi-cash fs-1 gold-text"></i>
                    <h6 class="text-white mt-2">Revenue Report</h6>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('reports.occupancy') }}" class="text-decoration-none">
                <div class="glass-card rounded-4 p-3 text-center">
                    <i class="bi bi-building fs-1 gold-text"></i>
                    <h6 class="text-white mt-2">Occupancy Report</h6>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('reports.bookings') }}" class="text-decoration-none">
                <div class="glass-card rounded-4 p-3 text-center">
                    <i class="bi bi-calendar-event fs-1 gold-text"></i>
                    <h6 class="text-white mt-2">Booking Report</h6>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('reports.guests') }}" class="text-decoration-none">
                <div class="glass-card rounded-4 p-3 text-center">
                    <i class="bi bi-people fs-1 gold-text"></i>
                    <h6 class="text-white mt-2">Guest Report</h6>
                </div>
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Bookings Chart
    const ctx1 = document.getElementById('bookingsChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: @json($months),
            datasets: [{
                label: 'Bookings',
                data: @json($counts),
                backgroundColor: 'rgba(212, 175, 55, 0.7)',
                borderColor: '#D4AF37',
                borderWidth: 2,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { labels: { color: '#fff' } } },
            scales: {
                y: { beginAtZero: true, ticks: { color: '#fff' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                x: { ticks: { color: '#fff' }, grid: { display: false } }
            }
        }
    });

    // Revenue Chart
    const ctx2 = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: @json($months),
            datasets: [{
                label: 'Revenue ($)',
                data: @json($revenueData),
                borderColor: '#D4AF37',
                backgroundColor: 'rgba(212, 175, 55, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#D4AF37',
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { labels: { color: '#fff' } } },
            scales: {
                y: { beginAtZero: true, ticks: { color: '#fff' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                x: { ticks: { color: '#fff' }, grid: { display: false } }
            }
        }
    });
</script>
@endpush
@endsection