@extends('layouts.app')
@section('title', 'Invoice Details')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2 premium-font gold-text"><i class="bi bi-receipt me-2"></i> Invoice #{{ $invoice->invoice_number }}</h1>
                    <a href="{{ route('invoices.index') }}" class="btn btn-outline-gold btn-sm rounded-pill"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <hr style="border-color: rgba(212,175,55,0.3);">

                <div class="row">
                    <div class="col-md-6">
                        <p><span class="text-white-50">Booking Ref:</span> {{ $invoice->booking->booking_reference ?? 'N/A' }}</p>
                        <p><span class="text-white-50">Guest:</span> {{ $invoice->booking->guest->first_name ?? 'N/A' }} {{ $invoice->booking->guest->last_name ?? '' }}</p>
                        <p><span class="text-white-50">Amount:</span> ${{ number_format($invoice->amount, 2) }}</p>
                        <p><span class="text-white-50">Tax:</span> ${{ number_format($invoice->tax, 2) }}</p>
                        <p><span class="text-white-50">Discount:</span> ${{ number_format($invoice->discount, 2) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><span class="text-white-50">Total Payable:</span> <strong class="gold-text">${{ number_format($invoice->total_payable, 2) }}</strong></p>
                        <p><span class="text-white-50">Status:</span> 
                            <span class="badge rounded-pill 
                                @if($invoice->status == 'paid') bg-success
                                @elseif($invoice->status == 'partial') bg-warning text-dark
                                @else bg-danger @endif">
                                {{ ucfirst($invoice->status) }}
                            </span>
                        </p>
                        <p><span class="text-white-50">Due Date:</span> {{ $invoice->due_date->format('d M Y') }}</p>
                        <p><span class="text-white-50">Notes:</span> {{ $invoice->notes ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection