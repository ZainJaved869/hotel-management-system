@extends('layouts.app')
@section('title', 'Order Details')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2 premium-font gold-text"><i class="bi bi-receipt me-2"></i> Order #{{ $restaurantOrder->order_number }}</h1>
                    <a href="{{ route('restaurant.index') }}" class="btn btn-outline-gold btn-sm rounded-pill"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <hr style="border-color: rgba(212,175,55,0.3);">

                <div class="row">
                    <div class="col-md-6">
                        <p><span class="text-white-50">Guest:</span> {{ $restaurantOrder->guest->first_name ?? 'Walk-in' }} {{ $restaurantOrder->guest->last_name ?? '' }}</p>
                        <p><span class="text-white-50">Room:</span> {{ $restaurantOrder->room->room_number ?? 'N/A' }}</p>
                        <p><span class="text-white-50">Table:</span> {{ $restaurantOrder->table->table_number ?? 'N/A' }}</p>
                        <p><span class="text-white-50">Order Type:</span> {{ ucfirst(str_replace('_', ' ', $restaurantOrder->order_type)) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><span class="text-white-50">Status:</span> 
                            <span class="badge rounded-pill 
                                @if($restaurantOrder->status == 'paid') bg-success
                                @elseif($restaurantOrder->status == 'ready' || $restaurantOrder->status == 'served') bg-primary
                                @elseif($restaurantOrder->status == 'preparing') bg-warning text-dark
                                @elseif($restaurantOrder->status == 'cancelled') bg-secondary
                                @else bg-danger @endif">
                                {{ ucfirst($restaurantOrder->status) }}
                            </span>
                        </p>
                        <p><span class="text-white-50">Subtotal:</span> ${{ number_format($restaurantOrder->subtotal, 2) }}</p>
                        <p><span class="text-white-50">Tax:</span> ${{ number_format($restaurantOrder->tax, 2) }}</p>
                        <p><span class="text-white-50">Discount:</span> ${{ number_format($restaurantOrder->discount, 2) }}</p>
                        <p><span class="text-white-50">Total:</span> <strong class="gold-text">${{ number_format($restaurantOrder->total, 2) }}</strong></p>
                    </div>
                </div>

                <div class="mt-3">
                    <h5 class="gold-text">Order Items</h5>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover">
                            <thead>
                                <tr><th>Item</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr>
                            </thead>
                            <tbody>
                                @foreach($restaurantOrder->items as $item)
                                <tr>
                                    <td>{{ $item->item_name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->unit_price, 2) }}</td>
                                    <td>${{ number_format($item->total_price, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($restaurantOrder->notes)
                <div class="mt-3">
                    <h5 class="gold-text">Notes</h5>
                    <p class="text-white-50">{{ $restaurantOrder->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection