@extends('layouts.app')
@section('title', 'Bookings Report')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">📅 Bookings Report</h1>
        <a href="{{ route('reports.index') }}" class="btn btn-outline-gold rounded-pill">
            <i class="bi bi-arrow-left me-2"></i> Back to Reports
        </a>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <form method="GET" action="{{ route('reports.bookings') }}" class="d-flex gap-2">
                <select name="year" class="form-select form-control-gold">
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-gold">Apply</button>
            </form>
        </div>
        <div class="col-md-4 text-end">
            <h5 class="text-white">Total Bookings: <span class="gold-text">{{ $totalBookings }}</span></h5>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4">
                <canvas id="bookingsChart" height="250"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-card rounded-4 p-4">
                <h5 class="gold-text">Booking Summary</h5>
                <div class="table-responsive">
                    <table class="table table-dark">
                        <thead>
                            <tr><th>Month</th><th>Total</th><th>Confirmed</th><th>Pending</th><th>Cancelled</th></tr>
                        </thead>
                        <tbody>
                            @foreach($months as $i => $month)
                            <tr>
                                <td>{{ $month }}</td>
                                <td>{{ $total[$i] ?? 0 }}</td>
                                <td>{{ $confirmed[$i] ?? 0 }}</td>
                                <td>{{ $pending[$i] ?? 0 }}</td>
                                <td>{{ $cancelled[$i] ?? 0 }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('bookingsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($months),
            datasets: [
                {
                    label: 'Confirmed',
                    data: @json($confirmed),
                    backgroundColor: 'rgba(40, 167, 69, 0.7)',
                },
                {
                    label: 'Pending',
                    data: @json($pending),
                    backgroundColor: 'rgba(255, 193, 7, 0.7)',
                },
                {
                    label: 'Cancelled',
                    data: @json($cancelled),
                    backgroundColor: 'rgba(220, 53, 69, 0.7)',
                }
            ]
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