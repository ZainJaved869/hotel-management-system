@extends('layouts.app')
@section('title', 'Edit Order')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-pencil-square me-2"></i> Edit Order #{{ $restaurantOrder->order_number }}</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('restaurant.update', $restaurantOrder) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label text-white-75">Guest</label>
                            <select name="guest_id" class="form-select form-control-gold">
                                <option value="">– Walk-in –</option>
                                @foreach($guests as $g)
                                    <option value="{{ $g->id }}" {{ old('guest_id', $restaurantOrder->guest_id)==$g->id ? 'selected' : '' }}>
                                        {{ $g->first_name }} {{ $g->last_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white-75">Room</label>
                            <select name="room_id" class="form-select form-control-gold">
                                <option value="">– Not applicable –</option>
                                @foreach($rooms as $r)
                                    <option value="{{ $r->id }}" {{ old('room_id', $restaurantOrder->room_id)==$r->id ? 'selected' : '' }}>
                                        {{ $r->room_number }} ({{ $r->room_type }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white-75">Table</label>
                            <select name="table_id" class="form-select form-control-gold">
                                <option value="">– No table –</option>
                                @foreach($tables as $t)
                                    <option value="{{ $t->id }}" {{ old('table_id', $restaurantOrder->table_id)==$t->id ? 'selected' : '' }}>
                                        Table {{ $t->table_number }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white-75">Order Type</label>
                            <select name="order_type" class="form-select form-control-gold" required>
                                <option value="dine_in" {{ old('order_type', $restaurantOrder->order_type)=='dine_in' ? 'selected' : '' }}>Dine In</option>
                                <option value="takeaway" {{ old('order_type', $restaurantOrder->order_type)=='takeaway' ? 'selected' : '' }}>Takeaway</option>
                                <option value="room_service" {{ old('order_type', $restaurantOrder->order_type)=='room_service' ? 'selected' : '' }}>Room Service</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white-75">Status</label>
                            <select name="status" class="form-select form-control-gold" required>
                                <option value="pending" {{ old('status', $restaurantOrder->status)=='pending' ? 'selected' : '' }}>Pending</option>
                                <option value="preparing" {{ old('status', $restaurantOrder->status)=='preparing' ? 'selected' : '' }}>Preparing</option>
                                <option value="ready" {{ old('status', $restaurantOrder->status)=='ready' ? 'selected' : '' }}>Ready</option>
                                <option value="served" {{ old('status', $restaurantOrder->status)=='served' ? 'selected' : '' }}>Served</option>
                                <option value="paid" {{ old('status', $restaurantOrder->status)=='paid' ? 'selected' : '' }}>Paid</option>
                                <option value="cancelled" {{ old('status', $restaurantOrder->status)=='cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-white-75">Notes</label>
                            <textarea name="notes" class="form-control form-control-gold" rows="2">{{ old('notes', $restaurantOrder->notes) }}</textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Update Order
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection