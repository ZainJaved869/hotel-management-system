@extends('layouts.app')
@section('title', 'New Restaurant Order')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-cup-hot me-2"></i> New Order</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('restaurant.store') }}" id="orderForm">
                    @csrf

                    <div class="row g-3">
                        {{-- Guest --}}
                        <div class="col-md-4">
                            <label class="form-label text-white-75"><i class="bi bi-person gold-text me-2"></i>Guest</label>
                            <select name="guest_id" class="form-select form-control-gold">
                                <option value="">– Walk-in –</option>
                                @foreach($guests as $g)
                                    <option value="{{ $g->id }}" {{ old('guest_id')==$g->id ? 'selected' : '' }}>
                                        {{ $g->first_name }} {{ $g->last_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Room --}}
                        <div class="col-md-4">
                            <label class="form-label text-white-75"><i class="bi bi-door-open gold-text me-2"></i>Room</label>
                            <select name="room_id" class="form-select form-control-gold">
                                <option value="">– Not applicable –</option>
                                @foreach($rooms as $r)
                                    <option value="{{ $r->id }}" {{ old('room_id')==$r->id ? 'selected' : '' }}>
                                        {{ $r->room_number }} ({{ $r->room_type }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Table --}}
                        <div class="col-md-4">
                            <label class="form-label text-white-75"><i class="bi bi-table gold-text me-2"></i>Table</label>
                            <select name="table_id" class="form-select form-control-gold">
                                <option value="">– No table –</option>
                                @foreach($tables as $t)
                                    <option value="{{ $t->id }}" {{ old('table_id')==$t->id ? 'selected' : '' }}>
                                        Table {{ $t->table_number }} (Capacity: {{ $t->capacity }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-white-50">Only available tables shown.</small>
                        </div>

                        {{-- Order Type --}}
                        <div class="col-md-4">
                            <label class="form-label text-white-75"><i class="bi bi-tag gold-text me-2"></i>Order Type</label>
                            <select name="order_type" class="form-select form-control-gold" required>
                                <option value="dine_in" {{ old('order_type')=='dine_in' ? 'selected' : '' }}>Dine In</option>
                                <option value="takeaway" {{ old('order_type')=='takeaway' ? 'selected' : '' }}>Takeaway</option>
                                <option value="room_service" {{ old('order_type')=='room_service' ? 'selected' : '' }}>Room Service</option>
                            </select>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-4">
                            <label class="form-label text-white-75"><i class="bi bi-check-circle gold-text me-2"></i>Status</label>
                            <select name="status" class="form-select form-control-gold" required>
                                <option value="pending" {{ old('status')=='pending' ? 'selected' : '' }}>Pending</option>
                                <option value="preparing" {{ old('status')=='preparing' ? 'selected' : '' }}>Preparing</option>
                                <option value="ready" {{ old('status')=='ready' ? 'selected' : '' }}>Ready</option>
                                <option value="served" {{ old('status')=='served' ? 'selected' : '' }}>Served</option>
                                <option value="paid" {{ old('status')=='paid' ? 'selected' : '' }}>Paid</option>
                                <option value="cancelled" {{ old('status')=='cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        {{-- Discount --}}
                        <div class="col-md-4">
                            <label class="form-label text-white-75"><i class="bi bi-tag gold-text me-2"></i>Discount</label>
                            <input type="number" step="0.01" name="discount" class="form-control form-control-gold" 
                                   placeholder="0.00" value="{{ old('discount', 0) }}">
                        </div>

                        {{-- Order Items --}}
                        <div class="col-12 mt-3">
                            <label class="form-label text-white-75"><i class="bi bi-list-ul gold-text me-2"></i>Order Items</label>
                            <div id="itemsContainer">
                                <div class="row g-2 item-row">
                                    <div class="col-md-5">
                                        <input type="text" name="items[0][name]" class="form-control form-control-gold" 
                                               placeholder="Item name" required>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" name="items[0][quantity]" class="form-control form-control-gold item-quantity" 
                                               placeholder="Qty" min="1" value="1" required>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" step="0.01" name="items[0][price]" class="form-control form-control-gold item-price" 
                                               placeholder="Price" min="0" required>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-danger w-100" onclick="removeItem(this)">✕</button>
                                    </div>
                                    <div class="col-12">
                                        <input type="text" name="items[0][instructions]" class="form-control form-control-gold" 
                                               placeholder="Special instructions (optional)">
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-outline-gold mt-2" onclick="addItem()">
                                <i class="bi bi-plus-circle me-2"></i> Add Item
                            </button>
                        </div>

                        {{-- Notes --}}
                        <div class="col-12">
                            <label class="form-label text-white-75"><i class="bi bi-card-text gold-text me-2"></i>Notes</label>
                            <textarea name="notes" class="form-control form-control-gold" rows="2">{{ old('notes') }}</textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Create Order
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let itemIndex = 1;

    function addItem() {
        const container = document.getElementById('itemsContainer');
        const row = document.createElement('div');
        row.className = 'row g-2 item-row mt-2';
        row.innerHTML = `
            <div class="col-md-5">
                <input type="text" name="items[${itemIndex}][name]" class="form-control form-control-gold" 
                       placeholder="Item name" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="items[${itemIndex}][quantity]" class="form-control form-control-gold item-quantity" 
                       placeholder="Qty" min="1" value="1" required>
            </div>
            <div class="col-md-3">
                <input type="number" step="0.01" name="items[${itemIndex}][price]" class="form-control form-control-gold item-price" 
                       placeholder="Price" min="0" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-danger w-100" onclick="removeItem(this)">✕</button>
            </div>
            <div class="col-12">
                <input type="text" name="items[${itemIndex}][instructions]" class="form-control form-control-gold" 
                       placeholder="Special instructions (optional)">
            </div>
        `;
        container.appendChild(row);
        itemIndex++;
    }

    function removeItem(btn) {
        const row = btn.closest('.item-row');
        if (document.querySelectorAll('.item-row').length > 1) {
            row.remove();
        } else {
            alert('You must have at least one item.');
        }
    }
</script>
@endpush
@endsection