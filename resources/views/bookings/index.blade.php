@extends('layouts.app')
@section('title', 'Manage Bookings')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">📅 Booking Management</h1>
        <a href="{{ route('bookings.create') }}" class="btn btn-gold btn-lg rounded-pill">
            <i class="bi bi-plus-circle me-2"></i> New Booking
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success/20 border-0 text-light rounded-3">{{ session('success') }}</div>
    @endif

    {{-- Search Bar – same design as rooms --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <form method="GET" action="{{ route('bookings.index') }}" class="d-flex">
                <input type="text" name="search" class="form-control form-control-gold rounded-end-0" 
                       placeholder="Search by guest, booking ref, room..." 
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-gold rounded-start-0">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-hover rounded-4 overflow-hidden">
            <thead class="gold-text" style="border-bottom: 2px solid var(--gold);">
                <tr>
                    <th>#</th>
                    <th>Ref</th>
                    <th>Guest</th>
                    <th>Room</th>
                    <th>Check‑in</th>
                    <th>Check‑out</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $booking->booking_reference }}</td>
                    <td>{{ $booking->guest->first_name ?? 'N/A' }} {{ $booking->guest->last_name ?? '' }}</td>
                    <td>{{ $booking->room->room_number ?? 'N/A' }}</td>
                    <td>{{ $booking->check_in->format('d M Y') }}</td>
                    <td>{{ $booking->check_out->format('d M Y') }}</td>
                    <td>
                        <span class="badge rounded-pill 
                            @if($booking->status == 'confirmed') bg-success
                            @elseif($booking->status == 'pending') bg-warning text-dark
                            @elseif($booking->status == 'checked_in') bg-primary
                            @elseif($booking->status == 'checked_out') bg-secondary
                            @else bg-danger @endif">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td>${{ number_format($booking->total_price, 2) }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('bookings.edit', $booking) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('bookings.destroy', $booking) }}" method="POST" 
                                  onsubmit="return confirm('Cancel this booking?')" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-white-50 py-4">No bookings found. <a href="{{ route('bookings.create') }}" class="gold-link">Create one</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $bookings->links() }}
</div>
@endsection