@extends('layouts.app')
@section('title', 'Cleaning Task Details')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2 premium-font gold-text"><i class="bi bi-brush me-2"></i> Cleaning Task Details</h1>
                    <a href="{{ route('cleanings.index') }}" class="btn btn-outline-gold btn-sm rounded-pill"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <hr style="border-color: rgba(212,175,55,0.3);">

                <div class="row">
                    <div class="col-md-6">
                        <p><span class="text-white-50">Room:</span> {{ $cleaning->room->room_number ?? 'N/A' }} ({{ $cleaning->room->room_type ?? '' }})</p>
                        <p><span class="text-white-50">Staff:</span> {{ $cleaning->staff->name ?? 'Unassigned' }}</p>
                        <p><span class="text-white-50">Cleaning Date:</span> {{ $cleaning->cleaning_date->format('d M Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><span class="text-white-50">Status:</span> 
                            <span class="badge rounded-pill 
                                @if($cleaning->status == 'completed') bg-success
                                @elseif($cleaning->status == 'in_progress') bg-warning text-dark
                                @else bg-danger @endif">
                                {{ ucfirst(str_replace('_', ' ', $cleaning->status)) }}
                            </span>
                        </p>
                        <p><span class="text-white-50">Notes:</span> {{ $cleaning->notes ?? '—' }}</p>
                        <p><span class="text-white-50">Created:</span> {{ $cleaning->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection