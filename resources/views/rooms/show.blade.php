@extends('layouts.app')
@section('title', 'Room Details')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2 premium-font gold-text"><i class="bi bi-door-open me-2"></i> Room #{{ $room->room_number }}</h1>
                    <a href="{{ route('rooms.index') }}" class="btn btn-outline-gold btn-sm rounded-pill"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <hr style="border-color: rgba(212,175,55,0.3);">
                <div class="row">
                    @if($room->image)
                    <div class="col-md-6">
                        <img src="{{ asset('storage/'.$room->image) }}" alt="Room" class="img-fluid rounded-3" style="max-height:300px; width:100%; object-fit:cover;">
                    </div>
                    <div class="col-md-6">
                    @else
                    <div class="col-12">
                    @endif
                        <table class="table table-borderless text-white">
                            <tr><th class="text-white-50">Room Type</th><td>{{ $room->room_type }}</td></tr>
                            <tr><th class="text-white-50">Category</th><td>{{ $room->category }}</td></tr>
                            <tr><th class="text-white-50">Floor</th><td>{{ $room->floor }}</td></tr>
                            <tr><th class="text-white-50">Bed Type</th><td>{{ $room->bed_type }}</td></tr>
                            <tr><th class="text-white-50">Price / Night</th><td class="gold-text fw-bold">${{ number_format($room->price_per_night, 2) }}</td></tr>
                            <tr><th class="text-white-50">Capacity</th><td>{{ $room->capacity }} guest(s)</td></tr>
                            <tr><th class="text-white-50">Status</th>
                                <td>
                                    <span class="badge rounded-pill 
                                        @if($room->status == 'available') bg-success
                                        @elseif($room->status == 'occupied') bg-danger
                                        @elseif($room->status == 'reserved') bg-warning text-dark
                                        @elseif($room->status == 'maintenance') bg-secondary
                                        @else bg-info @endif">
                                        {{ ucfirst($room->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr><th class="text-white-50">Amenities</th>
                                <td>
                                    @if(is_array($room->amenities))
                                        @foreach($room->amenities as $item)
                                            <span class="badge bg-gold-subtle text-gold me-1">{{ $item }}</span>
                                        @endforeach
                                    @else
                                        {{ $room->amenities }}
                                    @endif
                                </td>
                            </tr>
                            <tr><th class="text-white-50">Description</th><td>{{ $room->description ?? 'No description' }}</td></tr>
                            <tr><th class="text-white-50">Active</th><td>{{ $room->is_active ? '✅ Yes' : '❌ No' }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection