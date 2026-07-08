@extends('layouts.app')
@section('title', 'Edit Check‑In')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-pencil-square me-2"></i> Edit Check‑In</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('check-ins.update', $checkIn) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-calendar-event gold-text me-2"></i>Booking</label>
                            <select name="booking_id" class="form-select form-control-gold" required>
                                @foreach($bookings as $b)
                                    <option value="{{ $b->id }}" {{ old('booking_id', $checkIn->booking_id)==$b->id ? 'selected' : '' }}>
                                        {{ $b->booking_reference }} – {{ $b->guest->first_name ?? '' }} {{ $b->guest->last_name ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-clock gold-text me-2"></i>Check‑in Time</label>
                            <input type="datetime-local" name="check_in_time" class="form-control form-control-gold" 
                                   value="{{ old('check_in_time', $checkIn->check_in_time->format('Y-m-d\TH:i')) }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-white-75"><i class="bi bi-card-text gold-text me-2"></i>Notes</label>
                            <textarea name="notes" class="form-control form-control-gold" rows="2">{{ old('notes', $checkIn->notes) }}</textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Update
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection