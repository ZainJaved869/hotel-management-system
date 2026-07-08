@extends('layouts.app')
@section('title', 'Manage Guests')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">👤 Guest Management</h1>
        <a href="{{ route('guests.create') }}" class="btn btn-gold btn-lg rounded-pill">
            <i class="bi bi-person-plus me-2"></i> Add Guest
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success/20 border-0 text-light rounded-3">{{ session('success') }}</div>
    @endif

    {{-- Search Bar – same design as rooms and bookings --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <form method="GET" action="{{ route('guests.index') }}" class="d-flex">
                <input type="text" name="search" class="form-control form-control-gold rounded-end-0" 
                       placeholder="Search by name, email, phone..." 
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
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>VIP</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($guests as $guest)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $guest->first_name }} {{ $guest->last_name }}</td>
                    <td>{{ $guest->email }}</td>
                    <td>{{ $guest->phone }}</td>
                    <td>{!! $guest->is_vip ? '<span class="badge bg-gold text-dark">⭐ VIP</span>' : '—' !!}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            {{-- View --}}
                            <a href="{{ route('guests.show', $guest) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" 
                               title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            {{-- Edit --}}
                            <a href="{{ route('guests.edit', $guest) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" 
                               title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            {{-- Delete --}}
                            <form action="{{ route('guests.destroy', $guest) }}" method="POST" 
                                  onsubmit="return confirm('Delete this guest?')" class="d-inline">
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
                <tr><td colspan="6" class="text-center text-white-50 py-4">No guests found. <a href="{{ route('guests.create') }}" class="gold-link">Add one</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $guests->links() }}
</div>
@endsection