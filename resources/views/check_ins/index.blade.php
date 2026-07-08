@extends('layouts.app')
@section('title', 'Check‑Ins')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">📋 Check‑In Management</h1>
        <a href="{{ route('check-ins.create') }}" class="btn btn-gold btn-lg rounded-pill">
            <i class="bi bi-plus-circle me-2"></i> New Check‑In
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success/20 border-0 text-light rounded-3">{{ session('success') }}</div>
    @endif

    {{-- Search Bar – same design as other modules --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <form method="GET" action="{{ route('check-ins.index') }}" class="d-flex">
                <input type="text" name="search" class="form-control form-control-gold rounded-end-0" 
                       placeholder="Search by guest, room, booking ref..." 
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
                    <th>Guest</th>
                    <th>Room</th>
                    <th>Booking Ref</th>
                    <th>Check‑in Time</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($checkIns as $checkIn)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $checkIn->guest->first_name ?? 'N/A' }} {{ $checkIn->guest->last_name ?? '' }}</td>
                    <td>{{ $checkIn->room->room_number ?? 'N/A' }}</td>
                    <td>{{ $checkIn->booking->booking_reference ?? 'N/A' }}</td>
                    <td>{{ $checkIn->check_in_time->format('d M Y H:i') }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            {{-- View --}}
                            <a href="{{ route('check-ins.show', $checkIn) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" 
                               title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            {{-- Edit --}}
                            <a href="{{ route('check-ins.edit', $checkIn) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" 
                               title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            {{-- Delete --}}
                            <form action="{{ route('check-ins.destroy', $checkIn) }}" method="POST" 
                                  onsubmit="return confirm('Delete this check‑in?')" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" 
                                        title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-white-50 py-4">No check‑ins found. <a href="{{ route('check-ins.create') }}" class="gold-link">Create one</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $checkIns->links() }}
</div>
@endsection