<?php

namespace App\Http\Controllers\Admin;

use App\Models\AppNotification;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\StudentFee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentFeeController
{
    /**
     * Display all fee records
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $feesMonth = $request->input('fees_of_month');
        $programType = $request->get('program_type');

        // sorting inputs
        $sort = $request->get('sort', 'id');
        $direction = $request->get('direction', 'desc');

        // allowed columns (security)
        $allowedSorts = [
            'status',
            'fees_group',
            'fees_type',
            'fees_of_month',
            'amount',
            'discount',
            'payment_type',
            'payment_reference',
            'paid_date',
            'last_paid',
            'id',
            'created_at',

        ];

        if (! in_array($sort, $allowedSorts)) {
            $sort = 'id';
        }

        if (! in_array($direction, ['asc', 'desc'])) {
            $direction = 'desc';
        }

        $fees = StudentFee::with([
            'student:id,admission_number,first_name,last_name,program_type,course_name,course_duration,class_id,image',
            'student.class:id,name',
        ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {

                    $q->whereHas('student', function ($q2) use ($search) {
                        $q2->where('first_name', 'LIKE', "%{$search}%")
                            ->orWhere('last_name', 'LIKE', "%{$search}%");

                    })
                        ->orWhere('amount', 'LIKE', "%{$search}%")
                        ->orWhere('status', 'LIKE', "%{$search}%");

                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($feesMonth, function ($query) use ($feesMonth) {
                $query->where('fees_of_month', $feesMonth);
            })
            ->when(in_array($programType, ['coaching', 'computer']), function ($query) use ($programType) {
                $query->whereHas('student', fn ($studentQuery) => $studentQuery->where('program_type', $programType));
            })
            ->orderBy($sort, $direction)
            ->paginate(8)
            ->withQueryString();

        $feeMonths = StudentFee::whereNotNull('fees_of_month')
            ->where('fees_of_month', '!=', '')
            ->distinct()
            ->orderBy('fees_of_month')
            ->pluck('fees_of_month');

        return view('admin.fees.index', compact('fees', 'search', 'sort', 'direction', 'status', 'feesMonth', 'feeMonths', 'programType'));
    }

    /**
     * Show form to create fee
     */
    public function create($studentId)
    {
        $student = Student::with('class:id,name')->findOrFail($studentId, [
            'id',
            'first_name',
            'last_name',
            'program_type',
            'class_id',
            'course_name',
            'course_duration',
            'image',
        ]);

        $summary = $this->feeSummaryForStudent($student->id);

        return view('admin.fees.create', compact(
            'student'
        ) + $summary);
    }

    /**
     * Store fee record
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'fees_group' => 'required|string',
            'fees_type' => 'required|string',
            'amount' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'paid_date' => 'nullable|date',
            'fees_of_month' => 'nullable|string',
            'payment_type' => 'required|string',
            'payment_reference' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'required|in:paid,unpaid,partial',
            'last_paid' => 'nullable|string',
        ]);

        $fee = StudentFee::create($validated);
        $this->notifyStudentFee($fee, 'Fees added', 'Your fee record has been updated.');

        return redirect()->back()->with('success', 'Fee added successfully');
    }

    public function showBulkForm(Request $request)
    {
        $classes = ClassModel::all();
        $programType = $request->get('program_type', 'coaching');

        $students = [];

        if ($programType === 'computer') {
            $students = Student::where('program_type', 'computer')
                ->orderBy('first_name')
                ->get(['id', 'program_type', 'first_name', 'last_name', 'admission_number', 'course_name', 'course_duration', 'contact_number']);
        } elseif ($request->class_id) {
            $students = Student::where('class_id', $request->class_id)
                ->where('program_type', $programType)
                ->orderBy('first_name')
                ->get(['id', 'program_type', 'first_name', 'last_name', 'admission_number', 'class_id', 'father_name', 'contact_number']);
        }

        return view('admin.fees.bulk.create', compact('classes', 'students', 'programType'));
    }

    public function bulkFeeStore(Request $request)
    {
        $validated = $request->validate([
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
            'fees_group' => 'required|string',
            'fees_type' => 'required|string',
            'amount' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'paid_date' => 'nullable|date',
            'fees_of_month' => 'nullable|string',
            'payment_type' => 'required|string',
            'payment_reference' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'required|in:paid,unpaid,partial',
            'last_paid' => 'nullable|string',
        ]);

        $now = now();
        $studentIds = array_values(array_unique($validated['student_ids']));
        $students = Student::whereIn('id', $studentIds)->get(['id', 'user_id']);

        $feeRows = $students->map(fn ($student) => [
            'student_id' => $student->id,
            'fees_group' => $validated['fees_group'],
            'fees_type' => $validated['fees_type'],
            'amount' => $validated['amount'],
            'discount' => $validated['discount'] ?? 0,
            'paid_date' => $validated['paid_date'] ?? null,
            'fees_of_month' => $validated['fees_of_month'] ?? null,
            'payment_type' => $validated['payment_type'],
            'payment_reference' => $validated['payment_reference'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => $validated['status'],
            'last_paid' => $validated['last_paid'] ?? null,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        $notificationRows = $students
            ->whereNotNull('user_id')
            ->map(fn ($student) => [
                'user_id' => $student->user_id,
                'role' => 'student',
                'type' => 'fee',
                'title' => 'Fees assigned',
                'message' => 'Your fee record has been updated. Amount: ₹'.number_format((float) $validated['amount'], 0).', status: '.ucfirst($validated['status']).'.',
                'action_url' => route('student.fees', ['status' => $validated['status']]),
                'created_at' => $now,
                'updated_at' => $now,
            ])->all();

        DB::transaction(function () use ($feeRows, $notificationRows) {
            foreach (array_chunk($feeRows, 500) as $chunk) {
                StudentFee::insert($chunk);
            }

            foreach (array_chunk($notificationRows, 500) as $chunk) {
                AppNotification::insert($chunk);
            }
        });

        return back()->with('success', 'Fees assigned to selected students');
    }

    /**
     * Show single fee record
     */
    public function show($id)
    {
        $fee = StudentFee::with('student')->findOrFail($id);

        return view('fees.show', compact('fee'));
    }

    /**
     * Edit fee record
     */
    public function edit($id)
    {
        // Get the fee record
        $fee = StudentFee::with(['student.class:id,name'])->findOrFail($id);

        // Pass the student related to this fee
        $student = $fee->student;

        return view('admin.fees.edit', compact('fee', 'student'));
    }

    /**
     * Update fee record
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'fees_group' => 'required|string',
            'fees_type' => 'required|string',
            'amount' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'paid_date' => 'nullable|date',
            'fees_of_month' => 'nullable|string',
            'payment_type' => 'required|string',
            'payment_reference' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'required|in:paid,unpaid,partial',
            'last_paid' => 'nullable|string',
        ]);

        $fee = StudentFee::findOrFail($id);
        $oldStatus = $fee->status;
        $fee->update($validated);
        $title = $oldStatus !== $fee->status ? 'Fees status updated' : 'Fees updated';
        $this->notifyStudentFee($fee->fresh('student'), $title, 'Your fee record has been updated.');

        return redirect()->route('fees.index')
            ->with('success', 'Fee updated successfully');
    }

    /**
     * Delete fee record
     */
    public function destroy($id)
    {
        $fee = StudentFee::findOrFail($id);
        $fee->delete();

        return redirect()->back()->with('success', 'Fee Moved to Trash successfully');
    }

    public function showtrashfees()
    {
        $fees = StudentFee::withTrashed()
            ->with(['student' => function ($query) {
                $query->withTrashed();
            }])
            ->where(function ($query) {
                $query->whereNotNull('deleted_at') // Fee deleted
                    ->orWhereHas('student', function ($q) {
                        $q->whereNotNull('deleted_at'); // Student deleted
                    });
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('admin.fees.trash.index', compact('fees'));
    }

    public function restore($id)
    {
        $fee = StudentFee::withTrashed()->findOrFail($id);
        $fee->restore();

        return redirect()->back()->with('success', 'Fee restored successfully');
    }

    public function forceDelete($id)
    {
        $fee = StudentFee::withTrashed()->findOrFail($id);
        $fee->forceDelete();

        return redirect()->back()->with('success', 'Fee permanently deleted');
    }

    /**
     * Student wise fee list
     */
    public function studentFees($studentId)
    {
        $student = Student::with('fees')->findOrFail($studentId);

        return view('fees.student-fees', compact('student'));
    }

    private function notifyStudentFee(StudentFee $fee, string $title, string $message): void
    {
        $fee->loadMissing('student:id,user_id');

        if (! $fee->student?->user_id) {
            return;
        }

        AppNotification::create([
            'user_id' => $fee->student->user_id,
            'role' => 'student',
            'type' => 'fee',
            'title' => $title,
            'message' => $message.' Amount: ₹'.number_format((float) $fee->amount, 0).', status: '.ucfirst($fee->status).'.',
            'action_url' => route('student.fees', ['status' => $fee->status]),
        ]);
    }

    private function feeSummaryForStudent(int $studentId): array
    {
        $summary = StudentFee::where('student_id', $studentId)
            ->selectRaw("
                COALESCE(SUM(amount), 0) as total_fees,
                COALESCE(SUM(discount), 0) as total_discount,
                COALESCE(SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END), 0) as total_paid_amount,
                COALESCE(SUM(CASE WHEN status = 'paid' THEN discount ELSE 0 END), 0) as total_paid_discount,
                COALESCE(SUM(CASE WHEN status = 'unpaid' THEN amount ELSE 0 END), 0) as total_unpaid_amount,
                COALESCE(SUM(CASE WHEN status = 'unpaid' THEN discount ELSE 0 END), 0) as total_unpaid_discount
            ")
            ->first();

        $totalPaidAmount = (float) $summary->total_paid_amount;
        $totalPaidDiscount = (float) $summary->total_paid_discount;
        $totalUnpaidAmount = (float) $summary->total_unpaid_amount;
        $totalUnpaidDiscount = (float) $summary->total_unpaid_discount;

        return [
            'totalFees' => (float) $summary->total_fees,
            'totalDiscount' => (float) $summary->total_discount,
            'netPaid' => $totalPaidAmount - $totalPaidDiscount,
            'totalOutstanding' => $totalUnpaidAmount - $totalUnpaidDiscount,
            'totalUnpaidAmount' => $totalUnpaidAmount,
            'totalUnpaidDiscount' => $totalUnpaidDiscount,
        ];
    }
}
