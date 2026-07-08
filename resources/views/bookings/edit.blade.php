@extends('layouts.app')
@section('title', 'Edit Booking')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-pencil-square me-2"></i> Edit Booking #{{ $booking->booking_reference }}</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('bookings.update', $booking) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Guest</label>
                            <select name="guest_id" class="form-select form-control-gold" required>
                                @foreach($guests as $guest)
                                    <option value="{{ $guest->id }}" {{ old('guest_id', $booking->guest_id)==$guest->id?'selected':'' }}>{{ $guest->first_name }} {{ $guest->last_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Room</label>
                            <select name="room_id" class="form-select form-control-gold" required>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" {{ old('room_id', $booking->room_id)==$room->id?'selected':'' }}>{{ $room->room_number }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Check‑in</label>
                            <input type="date" name="check_in" class="form-control form-control-gold" value="{{ old('check_in', $booking->check_in->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Check‑out</label>
                            <input type="date" name="check_out" class="form-control form-control-gold" value="{{ old('check_out', $booking->check_out->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Status</label>
                            <select name="status" class="form-select form-control-gold">
                                <option value="pending" {{ old('status',$booking->status)=='pending'?'selected':'' }}>Pending</option>
                                <option value="confirmed" {{ old('status',$booking->status)=='confirmed'?'selected':'' }}>Confirmed</option>
                                <option value="checked_in" {{ old('status',$booking->status)=='checked_in'?'selected':'' }}>Checked‑in</option>
                                <option value="checked_out" {{ old('status',$booking->status)=='checked_out'?'selected':'' }}>Checked‑out</option>
                                <option value="cancelled" {{ old('status',$booking->status)=='cancelled'?'selected':'' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Total Price</label>
                            <input type="number" step="0.01" name="total_price" class="form-control form-control-gold" value="{{ old('total_price', $booking->total_price) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-white-75">Notes</label>
                            <textarea name="notes" class="form-control form-control-gold" rows="2">{{ old('notes', $booking->notes) }}</textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Update Booking
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection