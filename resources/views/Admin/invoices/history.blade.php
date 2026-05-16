@extends('admin.layouts.app')

@section('title', 'Invoice History')

@section('content')



<div class="invoice-history">
    <h2>Invoice History</h2>

    <table class="invoice-table">
        <tr>
            <th>Invoice No</th>
            <th>Student Name</th>
            <th>Date of Bill</th>
            <th>Subtotal</th>

            <th>Total</th>
            <th>Status</th>
            <th>Items</th>
             <th>Action</th>
        </tr>

        @foreach($invoices as $invoice)
        <tr>
            <td>{{ $invoice->invoice_no }}</td>
            <td>
                {{ $invoice->student->first_name ?? '' }} {{ $invoice->student->last_name ?? '' }}
                @if($invoice->student)
                    |
                    @if(($invoice->student->program_type ?? 'coaching') === 'computer')
                        {{ $invoice->student->course_name ?? 'Computer Course' }}{{ $invoice->student->course_duration ? ' | '.$invoice->student->course_duration : '' }}
                    @else
                        {{ $invoice->student->class->name ?? '-' }}
                    @endif
                @endif
            </td>
            <td>{{ $invoice->invoice_date }}</td>
            <td>{{ $invoice->subtotal }}</td>
            <td>{{ $invoice->total_amount }}</td>
            <td>
                <span class="status-pill">{{ $invoice->status }}</span>
            </td>
            <td class="items-box">
                @foreach($invoice->items as $item)
                   <p class="m-0 p-0"> {{ $item->item_name }} ({{ $item->amount }})</p>
                @endforeach
            </td>
            <td>
                <a href="#" class="fee-btn" target="_blank">
                   Move to Trash
                </a>
            </td>
        </tr>
        @endforeach
    </table>
</div>

@endsection
