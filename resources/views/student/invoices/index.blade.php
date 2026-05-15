@extends('student.layouts.app')

@section('title', 'My Invoices')
@section('page_title', 'My Invoices')
@section('page_subtitle', 'Receipts generated for your paid fees')

@section('content')
<div class="portal-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Invoice No</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Items</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->invoice_no }}</td>
                        <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</td>
                        <td>₹{{ number_format($invoice->total_amount, 0) }}</td>
                        <td><span class="badge bg-success">{{ ucfirst($invoice->status) }}</span></td>
                        <td>
                            @foreach($invoice->items as $item)
                                <div>{{ $item->item_name }} - ₹{{ number_format($item->amount, 0) }}</div>
                            @endforeach
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">No invoices found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $invoices->links() }}
</div>
@endsection
