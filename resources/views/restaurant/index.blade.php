@extends('layouts.app')
@section('title', 'Restaurant Orders')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 gold-text premium-font">🍽️ Restaurant Management</h1>
        <div>
            <a href="{{ route('restaurant.tables') }}" class="btn btn-outline-gold btn-lg rounded-pill me-2">
                <i class="bi bi-table me-2"></i> Tables
            </a>
            <a href="{{ route('restaurant.create') }}" class="btn btn-gold btn-lg rounded-pill">
                <i class="bi bi-plus-circle me-2"></i> New Order
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success/20 border-0 text-light rounded-3">{{ session('success') }}</div>
    @endif

    {{-- Search and Filter --}}
    <div class="row mb-3">
        <div class="col-md-4">
            <form method="GET" action="{{ route('restaurant.index') }}" class="d-flex">
                <input type="text" name="search" class="form-control form-control-gold rounded-end-0" 
                       placeholder="Search by order # or guest..." 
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
                <option value="preparing" {{ request('status')=='preparing' ? 'selected' : '' }}>Preparing</option>
                <option value="ready" {{ request('status')=='ready' ? 'selected' : '' }}>Ready</option>
                <option value="served" {{ request('status')=='served' ? 'selected' : '' }}>Served</option>
                <option value="paid" {{ request('status')=='paid' ? 'selected' : '' }}>Paid</option>
                <option value="cancelled" {{ request('status')=='cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="order_type" class="form-select form-control-gold" onchange="this.form.submit()">
                <option value="">All Types</option>
                <option value="dine_in" {{ request('order_type')=='dine_in' ? 'selected' : '' }}>Dine In</option>
                <option value="takeaway" {{ request('order_type')=='takeaway' ? 'selected' : '' }}>Takeaway</option>
                <option value="room_service" {{ request('order_type')=='room_service' ? 'selected' : '' }}>Room Service</option>
            </select>
        </div>
        <div class="col-md-4 text-end">
            @if(request('status') || request('order_type') || request('search'))
                <a href="{{ route('restaurant.index') }}" class="btn btn-outline-gold rounded-pill">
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
                    <th>Order #</th>
                    <th>Guest</th>
                    <th>Room</th>
                    <th>Type</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->guest->first_name ?? 'N/A' }} {{ $order->guest->last_name ?? '' }}</td>
                    <td>{{ $order->room->room_number ?? 'N/A' }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $order->order_type)) }}</td>
                    <td>{{ $order->items->sum('quantity') }} items</td>
                    <td>${{ number_format($order->total, 2) }}</td>
                    <td>
                        <span class="badge rounded-pill 
                            @if($order->status == 'paid') bg-success
                            @elseif($order->status == 'ready' || $order->status == 'served') bg-primary
                            @elseif($order->status == 'preparing') bg-warning text-dark
                            @elseif($order->status == 'cancelled') bg-secondary
                            @else bg-danger @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('restaurant.show', $order) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('restaurant.edit', $order) }}" class="btn btn-sm btn-outline-gold" 
                               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; padding: 0;" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('restaurant.destroy', $order) }}" method="POST" 
                                  onsubmit="return confirm('Delete this order?')" class="d-inline">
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
                <tr><td colspan="9" class="text-center text-white-50 py-4">No orders found. <a href="{{ route('restaurant.create') }}" class="gold-link">Create one</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>
@endsection