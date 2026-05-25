@extends('student.layouts.app')

@section('title', 'My Fees')
@section('page_title', 'My Fees')
@section('page_subtitle', 'Track paid and pending fee records')

@section('content')
<div class="portal-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="mb-1">Fee Records</h5>
            <small class="text-muted">Paid, partial, and pending fee details</small>
        </div>
        <a href="{{ route('student.bill') }}" class="btn btn-primary">
            <i class="fa-solid fa-file-pdf"></i> View / Download Bill
        </a>
    </div>

    <form method="GET" action="{{ route('student.fees') }}" class="row g-2 align-items-end mb-3">
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">All Status</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Partial</option>
            </select>
        </div>
        <div class="col-md-4">
            <div class="student-action-row">
            <button class="btn btn-primary">Apply</button>
            <a href="{{ route('student.fees') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Group</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Discount</th>
                    <th>Paid</th>
                    <th>Balance</th>
                    <th>Status</th>
                    <th>Paid Date</th>
                    <th>Mode</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fees as $fee)
                    <tr>
                        <td>{{ $fee->fees_of_month ?? '-' }}</td>
                        <td>{{ $fee->fees_group }}</td>
                        <td>{{ $fee->fees_type }}</td>
                        <td>₹{{ number_format($fee->amount, 0) }}</td>
                        <td>{{ $fee->discount ? '₹'.number_format($fee->discount, 0) : '-' }}</td>
                        <td class="text-success">₹{{ number_format($fee->paid_amount ?? 0, 0) }}</td>
                        <td class="{{ ($fee->balance_amount ?? 0) > 0 ? 'text-danger' : 'text-success' }}">₹{{ number_format($fee->balance_amount ?? 0, 0) }}</td>
                        <td><span class="badge bg-{{ $fee->status === 'paid' ? 'success' : ($fee->status === 'partial' ? 'warning' : 'danger') }}">{{ $fee->status === 'partial' ? 'Partial Paid' : ucfirst($fee->status) }}</span></td>
                        <td>{{ $fee->paid_date ? \Carbon\Carbon::parse($fee->paid_date)->format('d M Y') : '-' }}</td>
                        <td>{{ $fee->status !== 'unpaid' ? ($fee->payment_type ?: '-') : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center text-muted">No fee records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $fees->links() }}
</div>
@endsection
