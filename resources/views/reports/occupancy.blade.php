@extends('layouts.app')
@section('title', 'Occupancy Report')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">🏨 Occupancy Report</h1>
        <a href="{{ route('reports.index') }}" class="btn btn-outline-gold rounded-pill">
            <i class="bi bi-arrow-left me-2"></i> Back to Reports
        </a>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <form method="GET" action="{{ route('reports.occupancy') }}" class="d-flex gap-2">
                <select name="year" class="form-select form-control-gold">
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-gold">Apply</button>
            </form>
        </div>
        <div class="col-md-4 text-end">
            <h5 class="text-white">Average Occupancy: <span class="gold-text">{{ $averageOccupancy }}%</span></h5>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4">
                <canvas id="occupancyChart" height="250"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-card rounded-4 p-4">
                <h5 class="gold-text">Monthly Occupancy</h5>
                <div class="table-responsive">
                    <table class="table table-dark">
                        <thead>
                            <tr><th>Month</th><th>Rate</th></tr>
                        </thead>
                        <tbody>
                            @foreach($months as $i => $month)
                            <tr>
                                <td>{{ $month }}</td>
                                <td>{{ $occupancyRates[$i] ?? 0 }}%</td>
                            </tr>
                            @endforeach
                            <tr class="gold-text"><td><strong>Average</strong></td><td><strong>{{ $averageOccupancy }}%</strong></td></tr>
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
    const ctx = document.getElementById('occupancyChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($months),
            datasets: [{
                label: 'Occupancy Rate (%)',
                data: @json($occupancyRates),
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
                y: { beginAtZero: true, max: 100, ticks: { color: '#fff' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                x: { ticks: { color: '#fff' }, grid: { display: false } }
            }
        }
    });
</script>
@endpush
@endsection