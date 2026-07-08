@extends('layouts.app')
@section('title', 'Low Stock Alert')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">⚠️ Low Stock Alert</h1>
        <a href="{{ route('inventory.index') }}" class="btn btn-outline-gold rounded-pill">
            <i class="bi bi-arrow-left me-2"></i> Back to Inventory
        </a>
    </div>

    @if($items->count() > 0)
    <div class="table-responsive">
        <table class="table table-dark table-hover rounded-4 overflow-hidden">
            <thead class="gold-text" style="border-bottom: 2px solid var(--gold);">
                <tr>
                    <th>#</th>
                    <th>SKU</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Reorder Level</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->sku }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category }}</td>
                    <td><span class="badge bg-danger">{{ $item->quantity }}</span></td>
                    <td>{{ $item->reorder_level }}</td>
                    <td>
                        <a href="{{ route('inventory.show', $item) }}" class="btn btn-sm btn-outline-gold">View</a>
                        <a href="{{ route('inventory.edit', $item) }}" class="btn btn-sm btn-outline-gold">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="alert alert-success bg-success/20 border-0 text-light rounded-3">
        <i class="bi bi-check-circle me-2"></i> All items are well-stocked.
    </div>
    @endif
</div>
@endsection