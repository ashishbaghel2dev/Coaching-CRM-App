@extends('student.layouts.app')

@section('title', 'My Bill')
@section('page_title', 'My Bill')
@section('page_subtitle', 'Preview and download your current pending fee bill')

@section('content')
<div class="portal-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="mb-1">Pending Fee Bill</h5>
            <small class="text-muted">Total due: ₹{{ number_format($invoice['total'], 0) }}</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('student.fees') }}" class="btn btn-outline-secondary">Back to Fees</a>
            @if($hasPendingFees)
                <a href="{{ route('student.bill.download') }}" class="btn btn-primary">
                    <i class="fa-solid fa-download"></i> Download PDF
                </a>
            @endif
        </div>
    </div>

    @if($hasPendingFees)
        <div id="loader" class="text-center text-muted py-4">
            Loading bill preview...
        </div>
        <iframe
            src="{{ route('student.bill.preview') }}"
            id="studentBillFrame"
            style="display: none; width: 100%; min-height: 760px; border: 1px solid #e5e7eb; border-radius: 8px;"
            onload="document.getElementById('loader').style.display='none'; this.style.display='block';">
        </iframe>
    @else
        <div class="alert alert-success mb-0">
            No pending or partial fee balance is available for billing.
        </div>
    @endif
</div>
@endsection
