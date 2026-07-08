@extends('layouts.app')
@section('title', 'Supplier Details')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2 premium-font gold-text"><i class="bi bi-truck me-2"></i> {{ $supplier->name }}</h1>
                    <a href="{{ route('suppliers.index') }}" class="btn btn-outline-gold btn-sm rounded-pill"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <hr style="border-color: rgba(212,175,55,0.3);">

                <div class="row">
                    <div class="col-md-6">
                        <p><span class="text-white-50">Name:</span> <strong>{{ $supplier->name }}</strong></p>
                        <p><span class="text-white-50">Contact Person:</span> {{ $supplier->contact_person ?? 'N/A' }}</p>
                        <p><span class="text-white-50">Email:</span> {{ $supplier->email ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><span class="text-white-50">Phone:</span> {{ $supplier->phone ?? 'N/A' }}</p>
                        <p><span class="text-white-50">Address:</span> {{ $supplier->address ?? 'N/A' }}</p>
                        <p><span class="text-white-50">Total Items:</span> <strong class="gold-text">{{ $supplier->inventoryItems->count() }}</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection