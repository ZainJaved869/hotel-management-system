@extends('layouts.app')
@section('title', 'Check‑Outs')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">📤 Check‑Out Management</h1>
        <a href="{{ route('check-outs.create') }}" class="btn btn-gold btn-lg rounded-pill">
            <i class="bi bi-plus-circle me-2"></i> New Check‑Out
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success/20 border-0 text-light rounded-3">{{ session('success') }}</div>
    @endif

    {{-- Search Bar – same design as other modules --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <form method="GET" action="{{ route('check-outs.index') }}" class="d-flex">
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
                    <th>Check‑out Time</th>
                    <th>Total Payable</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($checkOuts as $checkOut)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $checkOut->guest->first_name ?? 'N/A' }} {{ $checkOut->guest->last_name ?? '' }}</td>
                    <td>{{ $checkOut->room->room_number ?? 'N/A' }}</td>
                    <td>{{ $checkOut->booking->booking_reference ?? 'N/A' }}</td>
                    <td>{{ $checkOut->check_out_time->format('d M Y H:i') }}</td>
                    <td>${{ number_format($checkOut->total_payable, 2) }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('check-outs.show', $checkOut) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('check-outs.edit', $checkOut) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('check-outs.destroy', $checkOut) }}" method="POST" 
                                  onsubmit="return confirm('Delete this check‑out?')" class="d-inline">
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
                <tr><td colspan="7" class="text-center text-white-50 py-4">No check‑outs found. <a href="{{ route('check-outs.create') }}" class="gold-link">Create one</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $checkOuts->links() }}
</div>
@endsection