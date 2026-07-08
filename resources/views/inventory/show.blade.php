@extends('layouts.app')
@section('title', 'Item Details')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2 premium-font gold-text"><i class="bi bi-box-seam me-2"></i> {{ $inventory->name }}</h1>
                    <a href="{{ route('inventory.index') }}" class="btn btn-outline-gold btn-sm rounded-pill"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <hr style="border-color: rgba(212,175,55,0.3);">

                <div class="row">
                    <div class="col-md-6">
                        <p><span class="text-white-50">SKU:</span> {{ $inventory->sku }}</p>
                        <p><span class="text-white-50">Category:</span> {{ $inventory->category ?? 'N/A' }}</p>
                        <p><span class="text-white-50">Supplier:</span> {{ $inventory->supplier->name ?? 'N/A' }}</p>
                        <p><span class="text-white-50">Unit Price:</span> <strong class="gold-text">${{ number_format($inventory->unit_price, 2) }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <p><span class="text-white-50">Current Quantity:</span> 
                            <span class="badge rounded-pill 
                                @if($inventory->quantity <= $inventory->reorder_level) bg-danger
                                @else bg-secondary @endif">
                                {{ $inventory->quantity }}
                            </span>
                        </p>
                        <p><span class="text-white-50">Reorder Level:</span> {{ $inventory->reorder_level }}</p>
                        <p><span class="text-white-50">Description:</span> {{ $inventory->description ?? 'No description' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            {{-- Stock adjustment form --}}
            <div class="glass-card rounded-4 p-4 text-white">
                <h5 class="gold-text"><i class="bi bi-arrow-left-right me-2"></i> Adjust Stock</h5>
                <form method="POST" action="{{ route('inventory.adjust-stock', $inventory) }}">
                    @csrf
                    <div class="mb-2">
                        <select name="type" class="form-select form-control-gold" required>
                            <option value="in">+ Add Stock</option>
                            <option value="out">- Remove Stock</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <input type="number" name="quantity" class="form-control form-control-gold" placeholder="Quantity" required min="1">
                    </div>
                    <div class="mb-2">
                        <input type="text" name="reason" class="form-control form-control-gold" placeholder="Reason (e.g., purchase, usage)">
                    </div>
                    <button type="submit" class="btn btn-gold w-100">Update Stock</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Transaction History --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="glass-card rounded-4 p-4 text-white">
                <h5 class="gold-text"><i class="bi bi-clock-history me-2"></i> Stock Transaction History</h5>
                <div class="table-responsive">
                    <table class="table table-dark table-hover">
                        <thead>
                            <tr><th>Date</th><th>Type</th><th>Qty</th><th>Reason</th></tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $t)
                            <tr>
                                <td>{{ $t->transaction_date->format('d M Y') }}</td>
                                <td>
                                    <span class="badge rounded-pill 
                                        @if($t->type == 'in') bg-success
                                        @else bg-danger @endif">
                                        {{ strtoupper($t->type) }}
                                    </span>
                                </td>
                                <td>{{ $t->quantity }}</td>
                                <td>{{ $t->reason ?? '—' }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-white-50">No transactions yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection