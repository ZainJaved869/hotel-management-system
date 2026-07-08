@extends('layouts.app')
@section('title', 'Restaurant Tables')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">🍽️ Table Management</h1>
        <a href="{{ route('restaurant.index') }}" class="btn btn-outline-gold rounded-pill">
            <i class="bi bi-arrow-left me-2"></i> Back to Orders
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success/20 border-0 text-light rounded-3">{{ session('success') }}</div>
    @endif

    <div class="row g-4 mt-2">
        @forelse($tables as $table)
        <div class="col-md-3">
            <div class="glass-card rounded-4 p-3 text-center">
                <h3 class="gold-text">Table {{ $table->table_number }}</h3>
                <p class="text-white-50">Capacity: {{ $table->capacity }}</p>
                <p>
                    <span class="badge rounded-pill 
                        @if($table->status == 'available') bg-success
                        @elseif($table->status == 'reserved') bg-warning text-dark
                        @else bg-danger @endif">
                        {{ ucfirst($table->status) }}
                    </span>
                </p>
                <div class="d-grid gap-2">
                    <button onclick="updateTableStatus({{ $table->id }}, 'available')" class="btn btn-sm btn-outline-gold">Available</button>
                    <button onclick="updateTableStatus({{ $table->id }}, 'reserved')" class="btn btn-sm btn-outline-gold">Reserved</button>
                    <button onclick="updateTableStatus({{ $table->id }}, 'occupied')" class="btn btn-sm btn-outline-gold">Occupied</button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info bg-info/20 border-0 text-light rounded-3">
                No tables yet. <a href="#" class="gold-link" onclick="addTable()">Add a table</a> (you can also add via Tinker).
            </div>
        </div>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
    function updateTableStatus(tableId, status) {
        if (confirm('Update table status to ' + status + '?')) {
            fetch(`/restaurant/tables/${tableId}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status: status })
            }).then(response => {
                if (response.ok) {
                    window.location.reload();
                } else {
                    alert('Failed to update status.');
                }
            });
        }
    }

    function addTable() {
        alert('Please add tables via Tinker or create a seeder.');
        // You can implement a quick form if needed.
    }
</script>
@endpush
@endsection