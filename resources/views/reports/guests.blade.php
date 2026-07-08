@extends('layouts.app')
@section('title', 'Guests Report')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">👤 Guests Report</h1>
        <a href="{{ route('reports.index') }}" class="btn btn-outline-gold rounded-pill">
            <i class="bi bi-arrow-left me-2"></i> Back to Reports
        </a>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <form method="GET" action="{{ route('reports.guests') }}" class="d-flex gap-2">
                <select name="year" class="form-select form-control-gold">
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-gold">Apply</button>
            </form>
        </div>
        <div class="col-md-4 text-end">
            <h5 class="text-white">Total Guests: <span class="gold-text">{{ $totalGuests }}</span></h5>
            <span class="text-white-50">VIP: {{ $vipGuests }}</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4">
                <canvas id="guestsChart" height="250"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-card rounded-4 p-4">
                <h5 class="gold-text">Guest Summary</h5>
                <div class="table-responsive">
                    <table class="table table-dark">
                        <thead>
                            <tr><th>Month</th><th>Guests</th></tr>
                        </thead>
                        <tbody>
                            @foreach($months as $i => $month)
                            <tr>
                                <td>{{ $month }}</td>
                                <td>{{ $data[$i] ?? 0 }}</td>
                            </tr>
                            @endforeach
                            <tr class="gold-text"><td><strong>Total</strong></td><td><strong>{{ $totalGuests }}</strong></td></tr>
                            <tr><td>VIP Guests</td><td>{{ $vipGuests }}</td></tr>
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
    const ctx = document.getElementById('guestsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($months),
            datasets: [{
                label: 'New Guests',
                data: @json($data),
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
</script>
@endpush
@endsection