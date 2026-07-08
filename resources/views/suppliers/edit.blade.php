@extends('layouts.app')
@section('title', 'Edit Supplier')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-pencil-square me-2"></i> Edit Supplier</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('suppliers.update', $supplier) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Name</label>
                            <input type="text" name="name" class="form-control form-control-gold" value="{{ old('name', $supplier->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Contact Person</label>
                            <input type="text" name="contact_person" class="form-control form-control-gold" value="{{ old('contact_person', $supplier->contact_person) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Email</label>
                            <input type="email" name="email" class="form-control form-control-gold" value="{{ old('email', $supplier->email) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Phone</label>
                            <input type="text" name="phone" class="form-control form-control-gold" value="{{ old('phone', $supplier->phone) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-white-75">Address</label>
                            <textarea name="address" class="form-control form-control-gold" rows="2">{{ old('address', $supplier->address) }}</textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Update Supplier
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection