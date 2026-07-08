@extends('layouts.app')
@section('title', 'Cleaning Management')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">🧹 Cleaning Management</h1>
        <a href="{{ route('cleanings.create') }}" class="btn btn-gold btn-lg rounded-pill">
            <i class="bi bi-plus-circle me-2"></i> New Cleaning Task
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success/20 border-0 text-light rounded-3">{{ session('success') }}</div>
    @endif

    {{-- Search Bar --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <form method="GET" action="{{ route('cleanings.index') }}" class="d-flex">
                <input type="text" name="search" class="form-control form-control-gold rounded-end-0" 
                       placeholder="Search by room or staff..." 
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
                    <th>Room</th>
                    <th>Staff</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cleanings as $cleaning)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $cleaning->room->room_number ?? 'N/A' }}</td>
                    <td>{{ $cleaning->staff->name ?? 'Unassigned' }}</td>
                    <td>{{ $cleaning->cleaning_date->format('d M Y') }}</td>
                    <td>
                        <span class="badge rounded-pill 
                            @if($cleaning->status == 'completed') bg-success
                            @elseif($cleaning->status == 'in_progress') bg-warning text-dark
                            @else bg-danger @endif">
                            {{ ucfirst(str_replace('_', ' ', $cleaning->status)) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('cleanings.show', $cleaning) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('cleanings.edit', $cleaning) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('cleanings.destroy', $cleaning) }}" method="POST" 
                                  onsubmit="return confirm('Delete this cleaning task?')" class="d-inline">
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
                <tr><td colspan="6" class="text-center text-white-50 py-4">No cleaning tasks found. <a href="{{ route('cleanings.create') }}" class="gold-link">Create one</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $cleanings->links() }}
</div>
@endsection