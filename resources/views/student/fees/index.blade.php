@extends('student.layouts.app')

@section('title', 'My Fees')
@section('page_title', 'My Fees')
@section('page_subtitle', 'Track paid and pending fee records')

@section('content')
<div class="portal-card">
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
                    <th>Status</th>
                    <th>Paid Date</th>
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
                        <td><span class="badge bg-{{ $fee->status === 'paid' ? 'success' : ($fee->status === 'partial' ? 'warning' : 'danger') }}">{{ ucfirst($fee->status) }}</span></td>
                        <td>{{ $fee->paid_date ? \Carbon\Carbon::parse($fee->paid_date)->format('d M Y') : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">No fee records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $fees->links() }}
</div>
@endsection
