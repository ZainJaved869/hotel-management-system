@extends('layouts.app')
@section('title', 'Payment Details')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2 premium-font gold-text"><i class="bi bi-cash me-2"></i> Payment Details</h1>
                    <a href="{{ route('payments.index') }}" class="btn btn-outline-gold btn-sm rounded-pill"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <hr style="border-color: rgba(212,175,55,0.3);">

                <div class="row">
                    <div class="col-md-6">
                        <p><span class="text-white-50">Transaction ID:</span> {{ $payment->transaction_id }}</p>
                        <p><span class="text-white-50">Booking Ref:</span> {{ $payment->booking->booking_reference ?? 'N/A' }}</p>
                        <p><span class="text-white-50">Invoice:</span> {{ $payment->invoice->invoice_number ?? 'N/A' }}</p>
                        <p><span class="text-white-50">Amount:</span> ${{ number_format($payment->amount, 2) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><span class="text-white-50">Payment Method:</span> {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</p>
                        <p><span class="text-white-50">Status:</span> 
                            <span class="badge rounded-pill 
                                @if($payment->status == 'completed') bg-success
                                @elseif($payment->status == 'pending') bg-warning text-dark
                                @elseif($payment->status == 'failed') bg-danger
                                @else bg-secondary @endif">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </p>
                        <p><span class="text-white-50">Payment Date:</span> {{ $payment->payment_date->format('d M Y') }}</p>
                        <p><span class="text-white-50">Notes:</span> {{ $payment->notes ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection