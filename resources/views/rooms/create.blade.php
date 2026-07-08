@extends('layouts.app')
@section('title', 'Add New Room')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-plus-circle me-2"></i> Add New Room</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('rooms.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        {{-- Room Number --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-hash gold-text me-2"></i>Room Number</label>
                            <input type="text" name="room_number" class="form-control form-control-gold" placeholder="101" value="{{ old('room_number') }}" required>
                        </div>

                        {{-- Room Type --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-tag gold-text me-2"></i>Room Type</label>
                            <input type="text" name="room_type" class="form-control form-control-gold" placeholder="Deluxe Suite" value="{{ old('room_type') }}" required>
                        </div>

                        {{-- Category --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-grid gold-text me-2"></i>Category</label>
                            <input type="text" name="category" class="form-control form-control-gold" placeholder="Premium" value="{{ old('category') }}" required>
                        </div>

                        {{-- Floor --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-layers gold-text me-2"></i>Floor</label>
                            <input type="number" name="floor" class="form-control form-control-gold" placeholder="0" value="{{ old('floor') }}" required>
                        </div>

                        {{-- Bed Type --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-bed gold-text me-2"></i>Bed Type</label>
                            <input type="text" name="bed_type" class="form-control form-control-gold" placeholder="King" value="{{ old('bed_type') }}" required>
                        </div>

                        {{-- Price per Night --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-currency-dollar gold-text me-2"></i>Price per Night</label>
                            <input type="number" step="0.01" name="price_per_night" class="form-control form-control-gold" placeholder="99.99" value="{{ old('price_per_night') }}" required>
                        </div>

                        {{-- Capacity --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-people gold-text me-2"></i>Capacity</label>
                            <input type="number" name="capacity" class="form-control form-control-gold" placeholder="2" value="{{ old('capacity') }}" required>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-check-circle gold-text me-2"></i>Status</label>
                            <select name="status" class="form-select form-control-gold">
                                @foreach(\App\Models\Room::getStatuses() as $key => $label)
                                    <option value="{{ $key }}" {{ old('status')==$key?'selected':'' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Amenities (text input) --}}
                        <div class="col-12">
                            <label class="form-label text-white-75"><i class="bi bi-list-ul gold-text me-2"></i>Amenities (comma separated)</label>
                            <input type="text" name="amenities" class="form-control form-control-gold" placeholder="WiFi, TV, AC, Mini Bar" value="{{ old('amenities') }}">
                        </div>

                        {{-- Description --}}
                        <div class="col-12">
                            <label class="form-label text-white-75"><i class="bi bi-card-text gold-text me-2"></i>Description</label>
                            <textarea name="description" class="form-control form-control-gold" rows="3">{{ old('description') }}</textarea>
                        </div>

                        {{-- Image --}}
                        <div class="col-12">
                            <label class="form-label text-white-75"><i class="bi bi-image gold-text me-2"></i>Room Image</label>
                            <input type="file" name="image" class="form-control form-control-gold" accept="image/*">
                        </div>

                        {{-- Active --}}
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked {{ old('is_active')?'checked':'' }}>
                                <label class="form-check-label text-white-75" for="is_active"> Active</label>
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Create Room
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection