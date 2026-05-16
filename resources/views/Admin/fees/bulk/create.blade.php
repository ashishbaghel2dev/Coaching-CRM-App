@extends('admin.layouts.app')

@section('title', 'Add Student Fees')

@section('content')

<section class="student-form-section">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="part-box">

                <div class="part-head">
                  {{ ($programType ?? 'coaching') == 'computer' ? 'Computer Bulk Collect Fees' : 'Bulk Collect Fees' }}
                </div>

            </div>
            <div class="part-box">
                <form method="GET" action="{{ route('fees.bulk.form') }}">
                    <input type="hidden" name="program_type" value="{{ $programType ?? 'coaching' }}">
                    <div class="row mb-3">

                        @if(($programType ?? 'coaching') !== 'computer')
                            <div class="col-md-4">
                                <select name="class_id" class="form-control" required>
                                    <option value="">Select Class</option>
                                    @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ request('class_id')==$class->id ? 'selected' : ''
                                        }}>
                                        {{ $class->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif



                        <div class="col-md-4">
                            <button class="btn btn-primary">{{ ($programType ?? 'coaching') == 'computer' ? 'Load Computer Students' : 'Filter Students' }}</button>
                        </div>
                    </div>
                </form>

                <hr>

                <form action="{{ route('fees.bulk.store') }}" method="POST">
                    @csrf

                    <h5>Select Students</h5>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="selected-box-main">
                                <div class="student-card-inner mb-2">
                                    <input type="checkbox" id="selectAll">
                                    <div class="student-info">

                                        <h6 class="student-name text-danger">
                                            Select All</h6>
                                        <p class="student-meta">{{ ($programType ?? 'coaching') == 'computer' ? 'Select all computer students' : 'Select all students for particular class' }}</p>
                                    </div>
                                </div>

                                @foreach($students as $student)
                                <div class="student-select-card">
                                    <label class="student-card-inner">

                                        <input type="checkbox" name="student_ids[]" value="{{ $student->id }}">

                                        <div class="student-info">
                                            <h6 class="student-name">
                                                {{ $student->first_name }} {{ $student->last_name }}
                                            </h6>

                                            <p class="student-meta">
                                             <strong>{{ $student->program_type == 'computer' ? 'Course' : "Father's Name" }} :</strong> {{ $student->program_type == 'computer' ? (($student->course_name ?? '-').($student->course_duration ? ' | '.$student->course_duration : '')) : $student->father_name }}
                                                <span class="divider">|</span>
                                                {{ $student->contact_number }}
                                            </p>
                                        </div>

                                    </label>
                                </div>

                                @endforeach


                            </div>
                        </div>
                        <div class="col-lg-6">

                            <!-- Fees Fields -->
                            <input type="text" name="fees_group" placeholder="Fees Group" class="form-control mb-2"
                                required>
                            <input type="text" name="fees_type" placeholder="Fees Type" class="form-control mb-2"
                                required>
                            <input type="number" name="amount" placeholder="Amount" class="form-control mb-2" required>
                            <input type="number" name="discount" placeholder="Discount" class="form-control mb-2">

                            <input type="date" name="paid_date" class="form-control mb-2">
                            <input type="text" name="fees_of_month" placeholder="Month" class="form-control mb-2">

                            <select name="payment_type" class="form-control mb-2" required>
                                <option value="">Select Payment Type</option>
                                <option value="cash">Cash</option>
                                <option value="online">Online</option>
                            </select>

                            <input type="text" name="payment_reference" placeholder="Reference"
                                class="form-control mb-2">

                            <select name="status" class="form-control mb-3" required>
                                <option value="paid">Paid</option>
                                <option value="unpaid">Unpaid</option>
                                <option value="partial">Partial</option>
                            </select>
<button type="submit" class="btn btn-success"
    onclick="return confirm('Are you sure you want to assign fees to selected students?')">
    Assign Fees
</button>
                        </div>
                    </div>



                </form>

            </div>
        </div>
    </div>
</section>

<!-- Select All Script -->
<script>
    document.getElementById('selectAll')?.addEventListener('click', function () {
        let checkboxes = document.querySelectorAll('input[name="student_ids[]"]');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });
</script>

@endsection
