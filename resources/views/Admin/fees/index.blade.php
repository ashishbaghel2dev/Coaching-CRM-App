@extends('admin.layouts.app')

@section('title', 'Student Fees')

@section('content')
@php
function sortIcon($field,$sort,$direction){
if($sort == $field){
return $direction == 'asc'
? '<i class="fa-solid fa-arrow-up"></i>'
: '<i class="fa-solid fa-arrow-down"></i>';
}
return '<i class="fa-solid fa-sort"></i>';
}
@endphp
<div class="container-fluid">
    <div class="student-detail-header">
        <div>
            <h4 class="">Student Details</h4>
            <p class="breadcrum">Dashboard / {{ request('program_type') == 'computer' ? 'Computer Classes' : 'Student Fees' }}</p>
        </div>
        <div class="header-btn-box">
<a href="{{ route('fees.bulk.form') }}" class="login-detail-btn" data-bs-toggle="tooltip" data-bs-placement="top"
   title="Generate fees for selected students using a common fee structure">
   Generate Bulk Fees
</a>
<a href="{{ route('fees.trash.index') }}" class="login-detail-btn bg-warning text-black border-black" data-bs-toggle="tooltip" data-bs-placement="top"
   title="View deleted fee records">
   Trash
</a>

        </div>
    </div>
    <!-- Success Message -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Fees Table -->
    <div class="card shadow-sm border-0">
        <div class="fees-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0 fw-semibold text-dark">Fee Records</h5>
                </div>

                <div class="col-md-6 text-end ms-auto">

                    <form method="GET" action="{{ route('fees.index') }}" class="mb-3 ">
                        @if(request('program_type'))
                            <input type="hidden" name="program_type" value="{{ request('program_type') }}">
                        @endif
                        <div class="search-box flex-wrap">
                            <input type="text" name="search" value="{{ request('search') }}" class=""
                                placeholder="Search student / amount">
                            <select name="status" class="form-select form-select-sm w-auto">
                                <option value="">All Status</option>
                                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Partial</option>
                            </select>
                            <select name="fees_of_month" class="form-select form-select-sm w-auto">
                                <option value="">All Months</option>
                                @foreach($feeMonths as $month)
                                    <option value="{{ $month }}" {{ request('fees_of_month') == $month ? 'selected' : '' }}>
                                        {{ $month }}
                                    </option>
                                @endforeach
                            </select>
                            <button class="fee-btn">Search</button>
                            <a href="{{ route('fees.index') }}" class="login-detail-btn " data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Reset Filter">Reset</a>
                        </div>
                    </form>
                    
                </div>

            </div>
        </div>
        <div class="table-scroll">
            <div class="table-responsive">
                <table class="table  mb-0 align-middle">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th class="py-3">
                                <div class="sort-box">
                                    <span>Admission No</span>
                                </div>
                            </th>

                            <th class="py-3">
                                <div class="sort-box">
                                    <span>Student</span>
                                </div>
                            </th>
                            <th class="py-3 text-end">
                                <div class="sort-box ">
                                    <span>Amount</span>
                                    <a href="{{ route('fees.index', [
                    'sort' => 'amount',
                    'direction' => $sort == 'amount' && $direction == 'asc' ? 'desc' : 'asc'
                ] + request()->query()) }}">
                                        {!! sortIcon('amount',$sort,$direction) !!}
                                    </a>
                                </div>
                            </th>
                            <th class="py-3 text-center">
                                <div class="sort-box">
                                    <span>Bill Created</span>
                                    <a href="{{ route('fees.index', [
                    'sort' => 'created_at',
                    'direction' => $sort == 'created_at' && $direction == 'asc' ? 'desc' : 'asc'
                ] + request()->query()) }}">
                                        {!! sortIcon('created_at',$sort,$direction) !!}
                                    </a>
                                </div>
                            </th>
                            <th class="py-3">
                                <div class="sort-box">
                                    <span>Status</span>
                                    <a href="{{ route('fees.index', [
                    'sort' => 'status',
                    'direction' => $sort == 'status' && $direction == 'asc' ? 'desc' : 'asc'
                ] + request()->query()) }}">
                                        {!! sortIcon('status',$sort,$direction) !!}
                                    </a>
                                </div>
                            </th>

                            <th class="py-3 text-end">Paid</th>
                            <th class="py-3 text-end">Balance</th>

                            <th class="py-3 text-center">Action</th>
                            <th class="py-3">
                                <div class="sort-box">
                                    <span>Paid Date</span>
                                    <a href="{{ route('fees.index', [
                    'sort' => 'paid_date',
                    'direction' => $sort == 'paid_date' && $direction == 'asc' ? 'desc' : 'asc'
                ] + request()->query()) }}">
                                        {!! sortIcon('paid_date',$sort,$direction) !!}
                                    </a>
                                </div>
                            </th>
                            <th class="py-3">
                                <div class="sort-box">
                                    <span>Fees of Month</span>
                                    <a href="{{ route('fees.index', [
                    'sort' => 'fees_of_month',
                    'direction' => $sort == 'fees_of_month' && $direction == 'asc' ? 'desc' : 'asc'
                ] + request()->query()) }}">
                                        {!! sortIcon('fees_of_month',$sort,$direction) !!}
                                    </a>
                                </div>
                            </th>
                            <th class="py-3">
                                <div class="sort-box">
                                    <span>Mode of Payment</span>
                                    <a href="{{ route('fees.index', [
                    'sort' => 'payment_type',
                    'direction' => $sort == 'payment_type' && $direction == 'asc' ? 'desc' : 'asc'
                ] + request()->query()) }}">
                                        {!! sortIcon('payment_type',$sort,$direction) !!}
                                    </a>
                                </div>
                            </th>


                        </tr>
                    </thead>

                    <tbody>
                        @forelse($fees as $key => $fee)
                        <tr>
                            <td class="fw-semibold">{{ $fee->student->admission_number ?? '-' }}</td>
                            <td>
                                <div class="avatar-header">
                                    <div class="avatar">
                                        <img src="{{ ($fee->student && $fee->student->image) ? asset($fee->student->image) : asset('images/user.png') }}" alt="Student Avatar"
                                            class="profile-img">
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="nw fw-semibold text-dark mb-0">
                                            {{ $fee->student->first_name ?? 'Deleted' }} {{ $fee->student->last_name ??
                                            'Student' }}
                                        </div>
                                        <small class="text-muted">
                                            @if(($fee->student->program_type ?? 'coaching') === 'computer')
                                                {{ $fee->student->course_name ?? 'Computer Course' }}{{ $fee->student->course_duration ? ' | '.$fee->student->course_duration : '' }}
                                            @else
                                                {{ $fee->student->class->name ?? '-' }}
                                            @endif
                                        </small>
                                    </div>
                                </div>
                            </td>

                            <td class="fw-bold text-danger">
                                ₹{{ number_format($fee->amount ?? 2000, 0) }}
                            </td>
                            <td class="text-muted">
                                {{ \Carbon\Carbon::parse($fee->created_at ?? now())->format('d M Y') }}

                            </td>
                            <td class="">
                                @if($fee->status == 'paid')
                                <span
                                    class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-6">
                                    <i class="fas fa-check-circle me-1"></i>Paid
                                </span>
                                @elseif($fee->status == 'partial')
                                <span
                                    class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 fs-6">
                                    <i class="fas fa-clock me-1"></i>Partial Paid
                                </span>
                                @else
                                <span
                                    class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fs-6">
                                    <i class="fas fa-times-circle me-1"></i>Unpaid
                                </span>
                                @endif
                            </td>
                            <td class="fw-semibold text-success">
                                ₹{{ number_format($fee->paid_amount ?? 0, 0) }}
                            </td>
                            <td class="fw-semibold {{ ($fee->balance_amount ?? 0) > 0 ? 'text-danger' : 'text-success' }}">
                                ₹{{ number_format($fee->balance_amount ?? 0, 0) }}
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-2">
             
                                    <a href="{{ route('fees.edit', $fee->id) }}"  class="edit-btn px-1 py-1" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Edit Fees">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>


                                    <form action="{{ route('fees.destroy', $fee->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                     <button type="submit"
    onclick="return confirm('Do you want to move the fee to the trash?')"
    class="delete-btn px-1"
    data-bs-toggle="tooltip"
    data-bs-placement="top"
    title="Move Fee to Trash">
    <i class="fa-solid fa-trash"></i>
</button>
                                    </form>
                                </div>
                            </td>
                            <td class="text-muted">
                                {{ ($fee->status !== 'unpaid' && $fee->paid_date)
                                ? \Carbon\Carbon::parse($fee->paid_date)->format('d M Y')
                                : 'Not Paid Yet'
                                }}
                            </td>
                            <td class="text-muted">
                                {{$fee->fees_of_month }}

                            </td>
                            <td class="text-muted">

                                {{ ($fee->status !== 'unpaid' && $fee->payment_type)
                                ? $fee->payment_type
                                : 'Not Paid Yet'
                                }}


                            </td>


                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">No fee records found</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="text-muted small mt-3">
        Showing {{ $fees->firstItem() ?? 0 }}-{{ $fees->lastItem() ?? 0 }} of {{ $fees->total() }} fee records
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $fees->appends(request()->query())->links() }}
    </div>
</div>




@endsection
