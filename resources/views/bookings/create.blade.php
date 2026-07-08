@extends('layouts.app')
@section('title', 'New Booking')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-calendar-plus me-2"></i> Create Booking</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('bookings.store') }}">
                    @csrf
                    <div class="row g-3">

                        {{-- Guest – Simple Dropdown --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-person gold-text me-2"></i>Guest</label>
                            <select name="guest_id" class="form-select form-control-gold" required>
                                <option value="">– Select a guest –</option>
                                @foreach($guests as $g)
                                    <option value="{{ $g->id }}" 
                                        {{ (old('guest_id', isset($guest) ? $guest->id : '') == $g->id) ? 'selected' : '' }}>
                                        {{ $g->first_name }} {{ $g->last_name }} ({{ $g->email }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-white-50">Don’t see the guest? <a href="{{ route('guests.create') }}" class="gold-link">Add one</a></small>
                        </div>

                        {{-- Room --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-door-open gold-text me-2"></i>Room</label>
                            <select name="room_id" class="form-select form-control-gold" required>
                                <option value="">Select room</option>
                                @foreach($rooms as $r)
                                    <option value="{{ $r->id }}" {{ old('room_id')==$r->id ? 'selected' : '' }}>
                                        {{ $r->room_number }} ({{ $r->room_type }}) – ${{ $r->price_per_night }}/night
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Check‑in / Check‑out --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-calendar-check gold-text me-2"></i>Check‑in</label>
                            <input type="date" name="check_in" class="form-control form-control-gold" value="{{ old('check_in') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-calendar-x gold-text me-2"></i>Check‑out</label>
                            <input type="date" name="check_out" class="form-control form-control-gold" value="{{ old('check_out') }}" required>
                        </div>

                        {{-- Total Price --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-currency-dollar gold-text me-2"></i>Total Price</label>
                            <input type="number" step="0.01" name="total_price" class="form-control form-control-gold" placeholder="0.00" value="{{ old('total_price') }}" required>
                        </div>

                        {{-- Notes --}}
                        <div class="col-12">
                            <label class="form-label text-white-75"><i class="bi bi-card-text gold-text me-2"></i>Notes</label>
                            <textarea name="notes" class="form-control form-control-gold" rows="2">{{ old('notes') }}</textarea>
                        </div>

                        {{-- Submit --}}
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Create Booking
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection