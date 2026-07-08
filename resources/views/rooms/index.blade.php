@extends('layouts.app')
@section('title', 'Manage Rooms')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">🏨 Room Management</h1>
        <a href="{{ route('rooms.create') }}" class="btn btn-gold btn-lg rounded-pill">
            <i class="bi bi-plus-circle me-2"></i> Add New Room
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success/20 border-0 text-light rounded-3">{{ session('success') }}</div>
    @endif

    <!-- Search -->
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="input-group">
                <input type="text" id="searchRooms" class="form-control form-control-gold" placeholder="Search by room number or type...">
                <button class="btn btn-gold" type="button"><i class="bi bi-search"></i></button>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-hover rounded-4 overflow-hidden">
            <thead class="gold-text" style="border-bottom: 2px solid var(--gold);">
                <tr>
                    <th>#</th>
                    <th>Room</th>
                    <th>Type</th>
                    <th>Floor</th>
                    <th>Price/Night</th>
                    <th>Capacity</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $room->room_number }}</strong></td>
                    <td>{{ $room->room_type }}</td>
                    <td>{{ $room->floor }}</td>
                    <td>${{ number_format($room->price_per_night, 2) }}</td>
                    <td>{{ $room->capacity }}</td>
                    <td>
                        <span class="badge rounded-pill 
                            @if($room->status == 'available') bg-success
                            @elseif($room->status == 'occupied') bg-danger
                            @elseif($room->status == 'reserved') bg-warning text-dark
                            @elseif($room->status == 'maintenance') bg-secondary
                            @else bg-info @endif">
                            {{ ucfirst($room->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <!-- View Button -->
                            <a href="{{ route('rooms.show', $room) }}" class="btn btn-sm btn-outline-gold" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <!-- Edit Button -->
                            <a href="{{ route('rooms.edit', $room) }}" class="btn btn-sm btn-outline-gold" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <!-- Delete Button -->
                            <form action="{{ route('rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('Delete this room?')" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-white-50 py-4">No rooms found. <a href="{{ route('rooms.create') }}" class="gold-link">Add one now</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rooms->links() }}
</div>

@push('scripts')
<script>
    document.getElementById('searchRooms').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
</script>
@endpush
@endsection