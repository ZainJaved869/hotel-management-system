@extends('layouts.app')
@section('title', 'Staff Details')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2 premium-font gold-text"><i class="bi bi-person-badge me-2"></i> {{ $staff->name }}</h1>
                    <a href="{{ route('staff.index') }}" class="btn btn-outline-gold btn-sm rounded-pill"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <hr style="border-color: rgba(212,175,55,0.3);">

                <div class="row">
                    <div class="col-md-6">
                        <p><span class="text-white-50">Email:</span> {{ $staff->email }}</p>
                        <p><span class="text-white-50">Role:</span> <span class="badge bg-gold text-dark">{{ ucfirst($staff->role) }}</span></p>
                        <p><span class="text-white-50">Position:</span> {{ $staff->position ?? 'N/A' }}</p>
                        <p><span class="text-white-50">Phone:</span> {{ $staff->phone ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><span class="text-white-50">Hire Date:</span> {{ $staff->hire_date ? $staff->hire_date->format('d M Y') : 'N/A' }}</p>
                        <p><span class="text-white-50">Salary:</span> ${{ number_format($staff->salary ?? 0, 2) }}</p>
                        <p><span class="text-white-50">Status:</span> 
                            <span class="badge rounded-pill 
                                @if($staff->is_active) bg-success @else bg-danger @endif">
                                {{ $staff->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </p>
                        <p><span class="text-white-50">Address:</span> {{ $staff->address ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection