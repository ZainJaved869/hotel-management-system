@extends('layouts.app')
@section('title', 'Edit Maintenance Request')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-pencil-square me-2"></i> Edit Request</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('maintenances.update', $maintenance) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label text-white-75">Title</label>
                            <input type="text" name="title" class="form-control form-control-gold" 
                                   value="{{ old('title', $maintenance->title) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white-75">Room</label>
                            <select name="room_id" class="form-select form-control-gold" required>
                                @foreach($rooms as $r)
                                    <option value="{{ $r->id }}" {{ old('room_id', $maintenance->room_id)==$r->id ? 'selected' : '' }}>
                                        {{ $r->room_number }} ({{ $r->room_type }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white-75">Assign To</label>
                            <select name="assigned_to" class="form-select form-control-gold">
                                <option value="">– Unassigned –</option>
                                @foreach($staff as $s)
                                    <option value="{{ $s->id }}" {{ old('assigned_to', $maintenance->assigned_to)==$s->id ? 'selected' : '' }}>
                                        {{ $s->name }} ({{ $s->role }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white-75">Priority</label>
                            <select name="priority" class="form-select form-control-gold" required>
                                <option value="low" {{ old('priority', $maintenance->priority)=='low' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ old('priority', $maintenance->priority)=='medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ old('priority', $maintenance->priority)=='high' ? 'selected' : '' }}>High</option>
                                <option value="urgent" {{ old('priority', $maintenance->priority)=='urgent' ? 'selected' : '' }}>Urgent</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white-75">Status</label>
                            <select name="status" class="form-select form-control-gold" required>
                                <option value="pending" {{ old('status', $maintenance->status)=='pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ old('status', $maintenance->status)=='in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ old('status', $maintenance->status)=='completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ old('status', $maintenance->status)=='cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-white-75">Description</label>
                            <textarea name="description" class="form-control form-control-gold" rows="3" required>{{ old('description', $maintenance->description) }}</textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white-75">Scheduled Date</label>
                            <input type="date" name="scheduled_date" class="form-control form-control-gold" 
                                   value="{{ old('scheduled_date', $maintenance->scheduled_date ? $maintenance->scheduled_date->format('Y-m-d') : '') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white-75">Estimated Cost</label>
                            <input type="number" step="0.01" name="estimated_cost" class="form-control form-control-gold" 
                                   value="{{ old('estimated_cost', $maintenance->estimated_cost) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white-75">Actual Cost</label>
                            <input type="number" step="0.01" name="actual_cost" class="form-control form-control-gold" 
                                   value="{{ old('actual_cost', $maintenance->actual_cost) }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label text-white-75">Resolution Notes</label>
                            <textarea name="resolution_notes" class="form-control form-control-gold" rows="2">{{ old('resolution_notes', $maintenance->resolution_notes) }}</textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Update Request
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection