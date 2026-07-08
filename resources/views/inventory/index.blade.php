@extends('layouts.app')
@section('title', 'Inventory')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">📦 Inventory Management</h1>
        <div>
            <a href="{{ route('inventory.low-stock') }}" class="btn btn-outline-gold btn-lg rounded-pill me-2">
                <i class="bi bi-exclamation-triangle me-2"></i> Low Stock
            </a>
            <a href="{{ route('inventory.create') }}" class="btn btn-gold btn-lg rounded-pill">
                <i class="bi bi-plus-circle me-2"></i> Add Item
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success/20 border-0 text-light rounded-3">{{ session('success') }}</div>
    @endif

    {{-- Search --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <form method="GET" action="{{ route('inventory.index') }}" class="d-flex">
                <input type="text" name="search" class="form-control form-control-gold rounded-end-0" 
                       placeholder="Search by name, SKU, category..." value="{{ request('search') }}">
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
                    <th>SKU</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Supplier</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->sku }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category }}</td>
                    <td>
                        <span class="badge rounded-pill 
                            @if($item->quantity <= $item->reorder_level) bg-danger
                            @else bg-secondary @endif">
                            {{ $item->quantity }}
                        </span>
                    </td>
                    <td>${{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ $item->supplier->name ?? 'N/A' }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('inventory.show', $item) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('inventory.edit', $item) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('inventory.destroy', $item) }}" method="POST" 
                                  onsubmit="return confirm('Delete this item?')" class="d-inline">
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
                <tr><td colspan="8" class="text-center text-white-50 py-4">No inventory items. <a href="{{ route('inventory.create') }}" class="gold-link">Add one</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div>
@endsection