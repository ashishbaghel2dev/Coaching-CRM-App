@extends('admin.layouts.app')

@section('title', isset($fee) ? 'Edit Student Fees' : 'Add Student Fees')

@section('content')

<section class="student-form-section">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="part-box">

                <div class="part-head">
                    {{ isset($fee) ? 'Edit Fees' : 'Collect Fees' }}
                </div>

                <div class="student-strip">
                    {{-- Optional: student info --}}
                    <div class="student-left">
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
                </div>

                <div class="card fees-card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ isset($fee) ? 'Edit Fees' : 'Add Fees' }}</h5>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ isset($fee) ? route('fees.update', $fee->id) : route('fees.store') }}">
                            @csrf
                            @if(isset($fee))
                                @method('PUT')
                            @endif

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
                                    <input type="text" name="fees_group" class="form-control" required
                                           value="{{ $fee->fees_group ?? '' }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fees Type</label>
                                    <input type="text" name="fees_type" class="form-control" required
                                           value="{{ $fee->fees_type ?? '' }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Amount</label>
                                    <input type="number" name="amount" class="form-control" required
                                           value="{{ $fee->amount ?? '' }}">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Discount</label>
                                    <input type="number" name="discount" class="form-control"
                                           value="{{ $fee->discount ?? '' }}">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Paid Date</label>
                                    <input type="date" name="paid_date" class="form-control"
                                        >
                                           {{-- value="{{ $fee->paid_date ? $fee->paid_date->format('Y-m-d') : '' }}" --}}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fees Of Month</label>
                                    <input type="text" name="fees_of_month" class="form-control"
                                           placeholder="Jan 2026" value="{{ $fee->fees_of_month ?? '' }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Payment Type</label>
                                    <select name="payment_type" class="form-control" required>
                                        <option value="">Select</option>
                                        @foreach(['Cash', 'UPI', 'Bank', 'Card'] as $type)
                                            <option value="{{ $type }}" 
                                                {{ isset($fee) && $fee->payment_type == $type ? 'selected' : '' }}>
                                                {{ $type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Payment Reference</label>
                                <input type="text" name="payment_reference" class="form-control"
                                       value="{{ $fee->payment_reference ?? '' }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-control" required>
                                    @foreach(['paid', 'partial', 'unpaid'] as $status)
                                        <option value="{{ $status }}"
                                            {{ isset($fee) && $fee->status == $status ? 'selected' : '' }}>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Notes</label>
                                <textarea name="notes" class="form-control" rows="3">{{ $fee->notes ?? '' }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Last Paid</label>
                                <input type="text" name="last_paid" class="form-control"
                                       placeholder="Paid till March" value="{{ $fee->last_paid ?? '' }}">
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                {{ isset($fee) ? 'Update Fees' : 'Save Fees' }}
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
