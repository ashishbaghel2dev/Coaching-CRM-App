@extends('admin.layouts.app')

@section('title', 'Add Student Fees')

@section('content')

<section class="student-form-section">
    <div class="row justify-content-center">
        <div class="col-lg-12">
        <div class="part-box">

    <div class="part-head">
        Collect Fees
    </div>

<div class="student-strip">

    <div class="student-left">
        <img src="{{ asset($student->image ?: 'images/user.png') }}" alt="Student Image">

        <div class="student-info">
            <p class="student-name">
                {{ $student->first_name }} {{ $student->last_name }}
            </p>
            <p class="student-class">
                @if(($student->program_type ?? 'coaching') === 'computer')
                    {{ $student->course_name ?? 'Computer Course' }}{{ $student->course_duration ? ' | '.$student->course_duration : '' }}
                @else
                    {{ $student->class->name ?? '-' }}
                @endif
            </p>
        </div>
    </div>

    <div class="student-fee">
        <p class="label">Total Fees</p>
        <p class="amount">₹{{ $totalFees }}</p>
    </div>

    <div class="student-fee paid">
        <p class="label">Total Paid</p>
        <p class="amount">₹{{ $netPaid }}</p>
    </div>

    <div class="student-fee discount">
        <p class="label">Discount</p>
        <p class="amount">₹{{ $totalDiscount }}</p>
    </div>

    <div class="student-fee outstanding">
        <p class="label">Outstanding</p>
        <p class="amount">₹{{ $totalOutstanding }}</p>
    </div>

</div>


            <div class="card fees-card">
                <div class="card-header">
                    <h5 class="mb-0">Add Fees</h5>
                    <small class="text-muted">
                        {{ $student->first_name }} {{ $student->last_name }}
                    </small>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('fees.store') }}">
                        @csrf

                        <!-- Student -->
                        <input type="hidden" name="student_id" value="{{ $student->id }}">

                        <div class="mb-3">
                            <label class="form-label">Student</label>
                            <input type="text" class="form-control"
                                value="{{ $student->first_name }} {{ $student->last_name }}" readonly>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fees Group</label>
                                <input type="text" name="fees_group" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fees Type</label>
                                <input type="text" name="fees_type" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Amount</label>
                                <input type="number" name="amount" class="form-control" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Discount</label>
                                <input type="number" name="discount" class="form-control">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Student Paid</label>
                                <input type="number" name="paid_amount" class="form-control" min="0" step="0.01" placeholder="400">
                                <small class="text-muted">Remaining balance is calculated automatically.</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Paid Date</label>
                                <input type="date" name="paid_date" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fees Of Month</label>
                                <input type="text" name="fees_of_month" class="form-control" placeholder="Jan 2026">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Payment Type</label>
                                <select name="payment_type" class="form-control">
                                    <option value="">Select</option>
                                    @foreach(['Cash', 'UPI', 'Bank', 'Card'] as $type)
                                        <option value="{{ $type }}" {{ old('payment_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Payment Reference</label>
                            <input type="text" name="payment_reference" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control" required>
                                <option value="paid" {{ old('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="partial" {{ old('status') === 'partial' ? 'selected' : '' }}>Partial Paid</option>
                                <option value="unpaid" {{ old('status') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Last Paid</label>
                            <input type="text" name="last_paid" class="form-control" placeholder="Paid till March">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Save Fees
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
    </div>

  
    @endsection
