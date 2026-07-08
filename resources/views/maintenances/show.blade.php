@extends('layouts.app')
@section('title', 'Maintenance Request Details')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2 premium-font gold-text"><i class="bi bi-tools me-2"></i> Maintenance Request</h1>
                    <a href="{{ route('maintenances.index') }}" class="btn btn-outline-gold btn-sm rounded-pill"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <hr style="border-color: rgba(212,175,55,0.3);">

                <div class="row">
                    <div class="col-md-6">
                        <p><span class="text-white-50">Title:</span> <strong>{{ $maintenance->title }}</strong></p>
                        <p><span class="text-white-50">Room:</span> {{ $maintenance->room->room_number ?? 'N/A' }}</p>
                        <p><span class="text-white-50">Reported By:</span> {{ $maintenance->reporter->name ?? 'N/A' }}</p>
                        <p><span class="text-white-50">Assigned To:</span> {{ $maintenance->assignee->name ?? 'Unassigned' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><span class="text-white-50">Priority:</span> 
                            <span class="badge rounded-pill 
                                @if($maintenance->priority == 'urgent') bg-danger
                                @elseif($maintenance->priority == 'high') bg-warning text-dark
                                @elseif($maintenance->priority == 'medium') bg-info
                                @else bg-secondary @endif">
                                {{ ucfirst($maintenance->priority) }}
                            </span>
                        </p>
                        <p><span class="text-white-50">Status:</span> 
                            <span class="badge rounded-pill 
                                @if($maintenance->status == 'completed') bg-success
                                @elseif($maintenance->status == 'in_progress') bg-warning text-dark
                                @elseif($maintenance->status == 'cancelled') bg-secondary
                                @else bg-danger @endif">
                                {{ ucfirst(str_replace('_', ' ', $maintenance->status)) }}
                            </span>
                        </p>
                        <p><span class="text-white-50">Scheduled Date:</span> {{ $maintenance->scheduled_date ? $maintenance->scheduled_date->format('d M Y') : 'Not scheduled' }}</p>
                        <p><span class="text-white-50">Completed Date:</span> {{ $maintenance->completed_date ? $maintenance->completed_date->format('d M Y') : 'Not completed' }}</p>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <h5 class="gold-text">Description</h5>
                        <p class="text-white-50">{{ $maintenance->description }}</p>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-12">
                        <h5 class="gold-text">Cost Details</h5>
                        <p><span class="text-white-50">Estimated Cost:</span> ${{ number_format($maintenance->estimated_cost ?? 0, 2) }}</p>
                        <p><span class="text-white-50">Actual Cost:</span> ${{ number_format($maintenance->actual_cost ?? 0, 2) }}</p>
                    </div>
                </div>

                @if($maintenance->resolution_notes)
                <div class="row mt-2">
                    <div class="col-12">
                        <h5 class="gold-text">Resolution Notes</h5>
                        <p class="text-white-50">{{ $maintenance->resolution_notes }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection