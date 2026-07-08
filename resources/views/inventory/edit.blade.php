@extends('layouts.app')
@section('title', 'Edit Inventory Item')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-pencil-square me-2"></i> Edit Item</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('inventory.update', $inventory) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Name</label>
                            <input type="text" name="name" class="form-control form-control-gold" value="{{ old('name', $inventory->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">SKU</label>
                            <input type="text" name="sku" class="form-control form-control-gold" value="{{ old('sku', $inventory->sku) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Category</label>
                            <input type="text" name="category" class="form-control form-control-gold" value="{{ old('category', $inventory->category) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Unit Price</label>
                            <input type="number" step="0.01" name="unit_price" class="form-control form-control-gold" 
                                   value="{{ old('unit_price', $inventory->unit_price) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Quantity</label>
                            <input type="number" name="quantity" class="form-control form-control-gold" 
                                   value="{{ old('quantity', $inventory->quantity) }}" required min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Reorder Level</label>
                            <input type="number" name="reorder_level" class="form-control form-control-gold" 
                                   value="{{ old('reorder_level', $inventory->reorder_level) }}" required min="0">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-white-75">Supplier</label>
                            <select name="supplier_id" class="form-select form-control-gold">
                                <option value="">– None –</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}" {{ old('supplier_id', $inventory->supplier_id)==$s->id ? 'selected' : '' }}>
                                        {{ $s->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-white-75">Description</label>
                            <textarea name="description" class="form-control form-control-gold" rows="2">{{ old('description', $inventory->description) }}</textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Update Item
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection