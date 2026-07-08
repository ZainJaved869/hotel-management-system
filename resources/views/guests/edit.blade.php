@extends('layouts.app')
@section('title', 'Edit Guest')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-pencil-square me-2"></i> Edit Guest</h1>
                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('guests.update', $guest) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-75">First Name</label>
                            <input type="text" name="first_name" class="form-control form-control-gold" value="{{ old('first_name', $guest->first_name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Last Name</label>
                            <input type="text" name="last_name" class="form-control form-control-gold" value="{{ old('last_name', $guest->last_name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Email</label>
                            <input type="email" name="email" class="form-control form-control-gold" value="{{ old('email', $guest->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Phone</label>
                            <input type="text" name="phone" class="form-control form-control-gold" value="{{ old('phone', $guest->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">National ID</label>
                            <input type="text" name="national_id" class="form-control form-control-gold" value="{{ old('national_id', $guest->national_id) }}">
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="is_vip" id="is_vip" value="1" {{ old('is_vip', $guest->is_vip)?'checked':'' }}>
                                <label class="form-check-label text-white-75" for="is_vip"> VIP Guest</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-white-75">Address</label>
                            <textarea name="address" class="form-control form-control-gold" rows="2">{{ old('address', $guest->address) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-white-75">Emergency Contact</label>
                            <input type="text" name="emergency_contact" class="form-control form-control-gold" value="{{ old('emergency_contact', $guest->emergency_contact) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-white-75">Notes</label>
                            <textarea name="notes" class="form-control form-control-gold" rows="2">{{ old('notes', $guest->notes) }}</textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Update Guest
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection