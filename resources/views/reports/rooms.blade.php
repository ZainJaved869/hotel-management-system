@extends('layouts.app')
@section('title', 'Rooms Report')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">🏠 Rooms Report</h1>
        <a href="{{ route('reports.index') }}" class="btn btn-outline-gold rounded-pill">
            <i class="bi bi-arrow-left me-2"></i> Back to Reports
        </a>
    </div>

    <div class="row g-4">
        {{-- Status Summary --}}
        <div class="col-md-6">
            <div class="glass-card rounded-4 p-4">
                <h5 class="gold-text">Room Status</h5>
                <div class="table-responsive">
                    <table class="table table-dark">
                        <thead>
                            <tr><th>Status</th><th>Count</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Available</td><td>{{ $statusCounts['available'] ?? 0 }}</td></tr>
                            <tr><td>Occupied</td><td>{{ $statusCounts['occupied'] ?? 0 }}</td></tr>
                            <tr><td>Reserved</td><td>{{ $statusCounts['reserved'] ?? 0 }}</td></tr>
                            <tr><td>Maintenance</td><td>{{ $statusCounts['maintenance'] ?? 0 }}</td></tr>
                            <tr><td>Cleaning</td><td>{{ $statusCounts['cleaning'] ?? 0 }}</td></tr>
                            <tr class="gold-text"><td><strong>Total</strong></td><td><strong>{{ $totalRooms }}</strong></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Room Types --}}
        <div class="col-md-6">
            <div class="glass-card rounded-4 p-4">
                <h5 class="gold-text">Room Types</h5>
                <div class="table-responsive">
                    <table class="table table-dark">
                        <thead>
                            <tr><th>Type</th><th>Count</th></tr>
                        </thead>
                        <tbody>
                            @foreach($roomTypes as $type => $count)
                            <tr><td>{{ $type }}</td><td>{{ $count }}</td></tr>
                            @endforeach
                            <tr class="gold-text"><td><strong>Total</strong></td><td><strong>{{ $totalRooms }}</strong></td></tr>
                            <tr><td>Average Price / Night</td><td>${{ number_format($averagePrice, 2) }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection