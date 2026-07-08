@extends('layouts.app')
@section('title', 'New Maintenance Request')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-tools me-2"></i> New Maintenance Request</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('maintenances.store') }}">
                    @csrf
                    <div class="row g-3">
                        {{-- Title --}}
                        <div class="col-12">
                            <label class="form-label text-white-75"><i class="bi bi-card-heading gold-text me-2"></i>Title</label>
                            <input type="text" name="title" class="form-control form-control-gold" 
                                   placeholder="Brief title" value="{{ old('title') }}" required>
                        </div>

                        {{-- Room --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-door-open gold-text me-2"></i>Room</label>
                            <select name="room_id" class="form-select form-control-gold" required>
                                <option value="">– Select room –</option>
                                @foreach($rooms as $r)
                                    <option value="{{ $r->id }}" {{ old('room_id')==$r->id ? 'selected' : '' }}>
                                        {{ $r->room_number }} ({{ $r->room_type }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Assign To --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-person-badge gold-text me-2"></i>Assign To</label>
                            <select name="assigned_to" class="form-select form-control-gold">
                                <option value="">– Unassigned –</option>
                                @foreach($staff as $s)
                                    <option value="{{ $s->id }}" {{ old('assigned_to')==$s->id ? 'selected' : '' }}>
                                        {{ $s->name }} ({{ $s->role }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Priority --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-exclamation-triangle gold-text me-2"></i>Priority</label>
                            <select name="priority" class="form-select form-control-gold" required>
                                <option value="low" {{ old('priority')=='low' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ old('priority')=='medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ old('priority')=='high' ? 'selected' : '' }}>High</option>
                                <option value="urgent" {{ old('priority')=='urgent' ? 'selected' : '' }}>Urgent</option>
                            </select>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-check-circle gold-text me-2"></i>Status</label>
                            <select name="status" class="form-select form-control-gold" required>
                                <option value="pending" {{ old('status')=='pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ old('status')=='in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ old('status')=='completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ old('status')=='cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        {{-- Description --}}
                        <div class="col-12">
                            <label class="form-label text-white-75"><i class="bi bi-card-text gold-text me-2"></i>Description</label>
                            <textarea name="description" class="form-control form-control-gold" rows="3" required>{{ old('description') }}</textarea>
                        </div>

                        {{-- Scheduled Date --}}
                        <div class="col-md-4">
                            <label class="form-label text-white-75"><i class="bi bi-calendar gold-text me-2"></i>Scheduled Date</label>
                            <input type="date" name="scheduled_date" class="form-control form-control-gold" 
                                   value="{{ old('scheduled_date') }}">
                        </div>

                        {{-- Estimated Cost --}}
                        <div class="col-md-4">
                            <label class="form-label text-white-75"><i class="bi bi-currency-dollar gold-text me-2"></i>Estimated Cost</label>
                            <input type="number" step="0.01" name="estimated_cost" class="form-control form-control-gold" 
                                   placeholder="0.00" value="{{ old('estimated_cost') }}">
                        </div>

                        {{-- Actual Cost --}}
                        <div class="col-md-4">
                            <label class="form-label text-white-75"><i class="bi bi-cash gold-text me-2"></i>Actual Cost</label>
                            <input type="number" step="0.01" name="actual_cost" class="form-control form-control-gold" 
                                   placeholder="0.00" value="{{ old('actual_cost') }}">
                        </div>

                        {{-- Resolution Notes --}}
                        <div class="col-12">
                            <label class="form-label text-white-75"><i class="bi bi-check2-square gold-text me-2"></i>Resolution Notes</label>
                            <textarea name="resolution_notes" class="form-control form-control-gold" rows="2">{{ old('resolution_notes') }}</textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Create Request
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection