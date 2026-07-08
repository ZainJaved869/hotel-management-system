@extends('layouts.app')
@section('title', 'Maintenance')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">🔧 Maintenance Management</h1>
        <a href="{{ route('maintenances.create') }}" class="btn btn-gold btn-lg rounded-pill">
            <i class="bi bi-plus-circle me-2"></i> New Request
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success/20 border-0 text-light rounded-3">{{ session('success') }}</div>
    @endif

    {{-- Search and Filter Bar --}}
    <div class="row mb-3">
        <div class="col-md-4">
            <form method="GET" action="{{ route('maintenances.index') }}" class="d-flex">
                <input type="text" name="search" class="form-control form-control-gold rounded-end-0" 
                       placeholder="Search by title, room..." 
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-gold rounded-start-0">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-control-gold" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ request('status')=='in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="completed" {{ request('status')=='completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ request('status')=='cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="priority" class="form-select form-control-gold" onchange="this.form.submit()">
                <option value="">All Priority</option>
                <option value="low" {{ request('priority')=='low' ? 'selected' : '' }}>Low</option>
                <option value="medium" {{ request('priority')=='medium' ? 'selected' : '' }}>Medium</option>
                <option value="high" {{ request('priority')=='high' ? 'selected' : '' }}>High</option>
                <option value="urgent" {{ request('priority')=='urgent' ? 'selected' : '' }}>Urgent</option>
            </select>
        </div>
        <div class="col-md-4 text-end">
            @if(request('status') || request('priority') || request('search'))
                <a href="{{ route('maintenances.index') }}" class="btn btn-outline-gold rounded-pill">
                    <i class="bi bi-x-circle"></i> Clear Filters
                </a>
            @endif
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-hover rounded-4 overflow-hidden">
            <thead class="gold-text" style="border-bottom: 2px solid var(--gold);">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Room</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Assigned To</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($maintenances as $maintenance)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $maintenance->title }}</td>
                    <td>{{ $maintenance->room->room_number ?? 'N/A' }}</td>
                    <td>
                        <span class="badge rounded-pill 
                            @if($maintenance->priority == 'urgent') bg-danger
                            @elseif($maintenance->priority == 'high') bg-warning text-dark
                            @elseif($maintenance->priority == 'medium') bg-info
                            @else bg-secondary @endif">
                            {{ ucfirst($maintenance->priority) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge rounded-pill 
                            @if($maintenance->status == 'completed') bg-success
                            @elseif($maintenance->status == 'in_progress') bg-warning text-dark
                            @elseif($maintenance->status == 'cancelled') bg-secondary
                            @else bg-danger @endif">
                            {{ ucfirst(str_replace('_', ' ', $maintenance->status)) }}
                        </span>
                    </td>
                    <td>{{ $maintenance->assignee->name ?? 'Unassigned' }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('maintenances.show', $maintenance) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('maintenances.edit', $maintenance) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('maintenances.destroy', $maintenance) }}" method="POST" 
                                  onsubmit="return confirm('Delete this request?')" class="d-inline">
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
                <tr><td colspan="7" class="text-center text-white-50 py-4">No maintenance requests found. <a href="{{ route('maintenances.create') }}" class="gold-link">Create one</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $maintenances->links() }}
</div>
@endsection