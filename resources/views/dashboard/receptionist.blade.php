@extends('layouts.app')
@section('title', 'Receptionist Dashboard')

@section('content')
<div class="container-fluid mt-4">
    <h1 class="h2">📋 Receptionist Dashboard</h1>
    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Available Rooms</h5>
                    <p class="card-text display-6">18</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-secondary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Check-ins Today</h5>
                    <p class="card-text display-6">8</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-dark mb-3">
                <div class="card-body">
                    <h5 class="card-title">Check-outs Today</h5>
                    <p class="card-text display-6">5</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection