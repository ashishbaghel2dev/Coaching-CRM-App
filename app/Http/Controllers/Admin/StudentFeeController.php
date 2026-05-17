<?php

namespace App\Http\Controllers\Admin;

use App\Models\AppNotification;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\StudentFee;
use Illuminate\Http\Request;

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

        $fees = StudentFee::with('student')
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
        $student = Student::findOrFail($studentId);
        $fees = StudentFee::where('student_id', $student->id)->get();

        // Total fees generated
        $totalFees = $fees->sum('amount');

        // Total discount given
        $totalDiscount = $fees->sum('discount');

        // Paid fees
        $paidFees = $fees->where('status', 'paid');

        $totalPaidAmount = $paidFees->sum('amount');
        $totalPaidDiscount = $paidFees->sum('discount');

        $netPaid = $totalPaidAmount - $totalPaidDiscount;

        // Outstanding
        $unpaidFees = $fees->where('status', 'unpaid');

        $totalUnpaidAmount = $unpaidFees->sum('amount');
        $totalUnpaidDiscount = $unpaidFees->sum('discount');

        $totalOutstanding = $totalUnpaidAmount - $totalUnpaidDiscount;

        return view('admin.fees.create', compact(
            'student',
            'fees',
            'totalFees',
            'totalDiscount',
            'netPaid',
            'totalOutstanding',
            'totalUnpaidAmount',
            'totalUnpaidDiscount'
        ));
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
            'status' => 'required|in:paid,unpaid,partial',
        ]);

        $fee = StudentFee::create($validated);
        $this->notifyStudentFee($fee, 'Fees added', 'Tumhari fees update ho chuki hai.');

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
                ->get();
        } elseif ($request->class_id) {
            $students = Student::where('class_id', $request->class_id)
                ->where('program_type', $programType)
                ->orderBy('first_name')
                ->get();
        }

        return view('admin.fees.bulk.create', compact('classes', 'students', 'programType'));
    }

    public function bulkFeeStore(Request $request)
    {
        $request->validate([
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
            'status' => 'required|in:paid,unpaid,partial',
        ]);

        foreach ($request->student_ids as $studentId) {
            $fee = StudentFee::create([
                'student_id' => $studentId,
                'fees_group' => $request->fees_group,
                'fees_type' => $request->fees_type,
                'amount' => $request->amount,
                'discount' => $request->discount ?? 0,
                'paid_date' => $request->paid_date,
                'fees_of_month' => $request->fees_of_month,
                'payment_type' => $request->payment_type,
                'payment_reference' => $request->payment_reference,
                'status' => $request->status,
            ]);
            $this->notifyStudentFee($fee, 'Fees assigned', 'Tumhari fees update ho chuki hai.');
        }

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
    $fee = StudentFee::with('student')->findOrFail($id);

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
            'status' => 'required|in:paid,unpaid,partial',
        ]);

        $fee = StudentFee::findOrFail($id);
        $oldStatus = $fee->status;
        $fee->update($validated);
        $title = $oldStatus !== $fee->status ? 'Fees status updated' : 'Fees updated';
        $this->notifyStudentFee($fee->fresh('student'), $title, 'Tumhari fees update ho chuki hai.');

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
        $fee->loadMissing('student');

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
}
