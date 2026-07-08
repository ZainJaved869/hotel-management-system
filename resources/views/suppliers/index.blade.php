@extends('layouts.app')
@section('title', 'Suppliers')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">📦 Supplier Management</h1>
        <a href="{{ route('suppliers.create') }}" class="btn btn-gold btn-lg rounded-pill">
            <i class="bi bi-plus-circle me-2"></i> Add Supplier
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success/20 border-0 text-light rounded-3">{{ session('success') }}</div>
    @endif

    {{-- Search --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <form method="GET" action="{{ route('suppliers.index') }}" class="d-flex">
                <input type="text" name="search" class="form-control form-control-gold rounded-end-0" 
                       placeholder="Search by name, contact, email..." value="{{ request('search') }}">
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
                    <th>Contact Person</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $supplier)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $supplier->name }}</td>
                    <td>{{ $supplier->contact_person ?? '—' }}</td>
                    <td>{{ $supplier->email ?? '—' }}</td>
                    <td>{{ $supplier->phone ?? '—' }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('suppliers.show', $supplier) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" 
                                  onsubmit="return confirm('Delete this supplier?')" class="d-inline">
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
                <tr><td colspan="6" class="text-center text-white-50 py-4">No suppliers found. <a href="{{ route('suppliers.create') }}" class="gold-link">Add one</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $suppliers->links() }}
</div>
@endsection