<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\LaravelPdf\Facades\Pdf;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\StudentFee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;



// use App\Models\Invoice;


class InvoiceController
{


public function previewBill($id)
{
    $invoice = $this->getInvoiceData($id);

    return $this->invoicePdf($invoice)
    ->name('Bill-'.$invoice['invoice_no'].'.pdf')
    ->inline(); // Preview
}

public function downloadBill($id)
{
    $invoice = $this->getInvoiceData($id);

    return $this->invoicePdf($invoice)
    ->name('Bill-'.$invoice['invoice_no'].'.pdf')
    ->download(); // Download
}

public function previewCombinedBill($id)
{
    $invoice = $this->getCombinedInvoiceData($id);

    return $this->invoicePdf($invoice)
        ->name('Combined-Bill-'.$invoice['invoice_no'].'.pdf')
        ->inline();
}

public function downloadCombinedBill($id)
{
    $invoice = $this->getCombinedInvoiceData($id);

    return $this->invoicePdf($invoice)
        ->name('Combined-Bill-'.$invoice['invoice_no'].'.pdf')
        ->download();
}

public function studentBill()
{
    $student = $this->currentStudent();
    $invoice = $this->getInvoiceDataForStudent($student);
    $hasPendingFees = count($invoice['fees']) > 0;

    return view('student.invoices.bill-preview', compact('invoice', 'hasPendingFees'));
}

public function studentPreviewBill()
{
    $student = $this->currentStudent();
    $invoice = $this->getInvoiceDataForStudent($student);

    abort_if(count($invoice['fees']) === 0, 404, 'No pending fee bill is available.');

    return $this->invoicePdf($invoice)
        ->name('Bill-'.$invoice['invoice_no'].'.pdf')
        ->inline();
}

public function studentDownloadBill()
{
    $student = $this->currentStudent();
    $invoice = $this->getInvoiceDataForStudent($student);

    abort_if(count($invoice['fees']) === 0, 404, 'No pending fee bill is available.');

    return $this->invoicePdf($invoice)
        ->name('Bill-'.$invoice['invoice_no'].'.pdf')
        ->download();
}

public function studentInvoiceList(Request $request)
{
    $classes = ClassModel::all();
    $programType = $request->get('program_type');

    $students = Student::with(['class', 'fees'])
        ->when(in_array($programType, ['coaching', 'computer']), function ($query) use ($programType) {
            $query->where('program_type', $programType);
        })
        ->when($request->class_id, function ($query) use ($request) {
            $query->where('class_id', $request->class_id);
        })
        ->when($request->search, function ($query) use ($request) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', '%'.$request->search.'%')
                    ->orWhere('last_name', 'like', '%'.$request->search.'%')
                    ->orWhere('admission_number', 'like', '%'.$request->search.'%');
            });
        })
        ->whereHas('fees', function ($q) {
            $q->whereIn('status', ['unpaid', 'partial']);
        })
        ->get();

    return view('admin.invoices.student-list', compact('students', 'classes', 'programType'));
}

public function showEmailBillsForm(Request $request)
{
    $classes = ClassModel::orderBy('name')->get(['id', 'name']);
    $programType = $request->get('program_type');

    $students = Student::with([
        'class:id,name',
        'fees' => fn ($query) => $query->whereIn('status', ['unpaid', 'partial']),
    ])
        ->when(in_array($programType, ['coaching', 'computer']), fn ($query) => $query->where('program_type', $programType))
        ->when($request->filled('class_id'), fn ($query) => $query->where('class_id', $request->class_id))
        ->when($request->filled('search'), function ($query) use ($request) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', '%'.$request->search.'%')
                    ->orWhere('last_name', 'like', '%'.$request->search.'%')
                    ->orWhere('admission_number', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%');
            });
        })
        ->whereHas('fees', fn ($query) => $query->whereIn('status', ['unpaid', 'partial']))
        ->orderBy('first_name')
        ->get();

    return view('admin.invoices.email-student-bills', compact('students', 'classes', 'programType'));
}

public function sendStudentBillEmails(Request $request)
{
    $validated = $request->validate([
        'students' => ['required', 'array'],
        'students.*' => ['integer', 'exists:students,id'],
    ]);

    if (config('mail.default') !== 'smtp') {
        return back()->with('warning', 'Mail not sent. Current MAIL_MAILER is '.config('mail.default').'. Set MAIL_MAILER=smtp and run php artisan config:clear.');
    }

    if (blank(config('mail.mailers.smtp.host')) || (string) config('mail.mailers.smtp.port') === '2525') {
        return back()->with('warning', 'Mail not sent. SMTP host/port is not configured for Gmail. Update .env and run php artisan config:clear.');
    }

    $students = Student::with('class')
        ->whereIn('id', array_values(array_unique($validated['students'])))
        ->get();

    $sent = 0;
    $skipped = [];
    $failed = [];

    foreach ($students as $student) {
        if (blank($student->email)) {
            $skipped[] = $student->full_name.' has no email address.';
            continue;
        }

        $invoice = $this->getInvoiceData($student->id);

        if (($invoice['total'] ?? 0) <= 0 || empty($invoice['fees'])) {
            $skipped[] = $student->full_name.' has no pending bill amount.';
            continue;
        }

        try {
            Mail::send('emails.student-bill-html', [
                'student' => $student,
                'invoice' => $invoice,
            ], function ($message) use ($student, $invoice) {
                $message->to($student->email, $student->full_name)
                    ->subject('Pending Fee Bill - '.$invoice['business_name']);
            });

            $sent++;
        } catch (Throwable $e) {
            Log::error('Student bill email failed', [
                'student_id' => $student->id,
                'email' => $student->email,
                'error' => $e->getMessage(),
            ]);

            $failed[] = $student->full_name.': '.$e->getMessage();
        }
    }

    $message = $sent.' student bill email'.($sent === 1 ? '' : 's').' sent successfully.';

    if ($failed) {
        return back()
            ->with($sent > 0 ? 'success' : 'warning', $message)
            ->with('warning', 'Some emails failed. '.implode(' ', $failed));
    }

    if ($skipped) {
        return back()
            ->with('success', $message)
            ->with('warning', implode(' ', $skipped));
    }

    return back()->with('success', $message);
}

public function previewMultiple()
{
    $studentIds = session('bill_student_ids', []);

    if (! $studentIds) {
        return redirect()->back()->with('error', 'No bills selected');
    }

    $students = Student::with('class')
        ->whereIn('id', $studentIds)
        ->orderBy('first_name')
        ->get();

    return view('admin.invoices.preview-multiple', compact('students'));
}



public function generateMultipleBills(Request $request)
{
    $studentIds = array_values(array_unique(array_map('intval', $request->input('students', []))));

    if (!$studentIds) {
        return back()->with('error', 'No students selected');
    }

    return redirect()->route('invoices.preview-multiple')
        ->with('bill_student_ids', $studentIds);
}

public function downloadMultiple(Request $request)
{
    $studentIds = array_values(array_unique(array_map('intval', $request->input('students', []))));

    if (!$studentIds) {
        return back()->with('error', 'No students selected');
    }

    $zipFileName = 'All_Bills_'.time().'.zip';
    $tempDir = storage_path('app/temp-bills');
    $zipPath = $tempDir.'/'.$zipFileName;

    if (! is_dir($tempDir)) {
        mkdir($tempDir, 0755, true);
    }

    $zip = new \ZipArchive;
    $tempFiles = [];

    if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {

        foreach ($studentIds as $studentId) {
            $invoice = $this->getInvoiceData($studentId, true);

            if (empty($invoice['fees']) || ($invoice['total'] ?? 0) <= 0) {
                continue;
            }

            $fileName = 'Bill-'.$invoice['invoice_no'].'.pdf';
            $filePath = $tempDir.'/'.$fileName;

            $this->invoicePdf($invoice)->save($filePath);

            if (file_exists($filePath)) {
                $zip->addFile($filePath, $fileName);
                $tempFiles[] = $filePath;
            }
        }

        $zip->close();

        foreach ($tempFiles as $tempFile) {
            if (file_exists($tempFile)) {
                unlink($tempFile);
            }
        }

    } else {
        return back()->with('error', 'Could not create ZIP file');
    }

    if (! file_exists($zipPath) || count($tempFiles) === 0) {
        if (file_exists($zipPath)) {
            unlink($zipPath);
        }

        return back()->with('error', 'Could not generate bill ZIP');
    }

    return response()->download($zipPath)->deleteFileAfterSend(true);
}






private function getInvoiceData($id, $saveInvoice = false)
{
    $student = Student::with('class')->findOrFail($id);

    Log::info('Invoice generation started for student ID: '.$id);
    Log::info('Save invoice flag: '.($saveInvoice ? 'YES' : 'NO'));

    // Invoice number
    $lastInvoice = DB::table('invoices')->max('invoice_no');
    $billNumber = $lastInvoice ? $lastInvoice + 1 : 1;

    Log::info('Generated Invoice Number: '.$billNumber);

    // Outstanding fees
    $feesData = StudentFee::where('student_id', $student->id)
                ->whereIn('status', ['unpaid', 'partial'])
                ->get();

    Log::info('Unpaid Fees Count: '.count($feesData));

    $feesArray = [];
    foreach ($feesData as $fee) {
        $feesArray[] = [
            'id' => $fee->id,
            'month' => $fee->fees_of_month,
            'amount' => $fee->balance_amount,
        ];
    }

    $totalAmount = collect($feesArray)->sum('amount');
    Log::info('Total Amount: '.$totalAmount);

    $amountInWords = ucfirst($this->convertNumberToWords($totalAmount));

    // Save Invoice & Items only when downloading
    if ($saveInvoice && count($feesArray) > 0) {

        Log::info('Saving invoice to database...');

        DB::beginTransaction();

        try {
            $invoiceId = DB::table('invoices')->insertGetId([
                'invoice_no'   => $billNumber,
                'student_id'   => $student->id,
                'subtotal'     => $totalAmount,
                'discount'     => 0,
                'tax'          => 0,
                'total_amount' => $totalAmount,
                'invoice_date' => now(),
                'status'       => 'paid',
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            Log::info('Invoice saved with ID: '.$invoiceId);

       

            foreach ($feesArray as $fee) {
                DB::table('invoice_items')->insert([
                    
                    'invoice_id' => $invoiceId,
                    'student_fee_id' => $fee['id'] ?? null,
                    'item_name'  => $fee['month'],
                    'amount'     => $fee['amount'],
                            'quantity'  => 1,
                    'total'     => $fee['amount'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            Log::info('Invoice items saved');

            DB::commit();
            Log::info('Transaction committed');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Invoice Save Failed: '.$e->getMessage());
        }
    }

    return [
        'invoice_no'     => $billNumber,
        'business_name'   => $student->program_type === 'computer' ? 'YOUTH COMPUTER CLASSES' : 'YOUTH COACHING CENTER',
        'program_type'    => $student->program_type,
        'student_name'   => $student->first_name . " " . $student->last_name,
        'class'          => $student->program_type === 'computer' ? ($student->course_name ?? '-') : ($student->class->name ?? '-'),
        'course_duration'=> $student->course_duration,
        'fathername'     => $student->father_name,
        'contact'        => $student->contact_number,
        'fees'           => $feesArray,
        'total'          => $totalAmount,
        'total_in_words' => $amountInWords,
        'invoice_date'   => now()->format('d-m-Y'),
    ];
}

private function getCombinedInvoiceData($id)
{
    $student = Student::with('class')->findOrFail($id);

    $familyStudents = Student::with('class')
        ->where(function ($query) use ($student) {
            $query->where('id', $student->id);

            if ($student->sibling_group_id) {
                $query->orWhere('sibling_group_id', $student->sibling_group_id);
            }
        })
        ->orderByRaw('id = ? desc', [$student->id])
        ->orderBy('first_name')
        ->get();

    $lastInvoice = DB::table('invoices')->max('invoice_no');
    $billNumber = $lastInvoice ? $lastInvoice + 1 : 1;

    $feesData = StudentFee::with('student.class')
        ->whereIn('student_id', $familyStudents->pluck('id'))
        ->whereIn('status', ['unpaid', 'partial'])
        ->orderBy('student_id')
        ->get();

    $feesArray = [];
    foreach ($feesData as $fee) {
        $feeStudent = $fee->student;
        $feesArray[] = [
            'id' => $fee->id,
            'student_name' => trim($feeStudent->first_name.' '.$feeStudent->last_name),
            'month' => $fee->fees_of_month,
            'amount' => $fee->balance_amount,
        ];
    }

    $totalAmount = collect($feesArray)->sum('amount');
    $programTypes = $familyStudents->pluck('program_type')->unique();

    return [
        'invoice_no' => $billNumber,
        'business_name' => $programTypes->count() === 1 && $programTypes->first() === 'computer'
            ? 'YOUTH COMPUTER CLASSES'
            : ($programTypes->count() === 1 ? 'YOUTH COACHING CENTER' : 'YOUTH GROUP'),
        'program_type' => $programTypes->count() === 1 ? $programTypes->first() : 'combined',
        'student_name' => $familyStudents->map(fn ($familyStudent) => $familyStudent->full_name)->implode(', '),
        'class' => $familyStudents->map(function ($familyStudent) {
            if (($familyStudent->program_type ?? 'coaching') === 'computer') {
                return $familyStudent->course_name ?: '-';
            }

            return $familyStudent->class->name ?? '-';
        })->unique()->implode(', '),
        'course_duration' => null,
        'fathername' => $student->father_name,
        'contact' => $student->contact_number,
        'fees' => $feesArray,
        'total' => $totalAmount,
        'total_in_words' => ucfirst($this->convertNumberToWords($totalAmount)),
        'invoice_date' => now()->format('d-m-Y'),
        'is_combined' => true,
    ];
}

private function invoicePdf(array $invoice)
{
    return Pdf::view('bills.invoice', [
        'invoice' => $invoice,
    ])
        ->driver('dompdf')
        ->format('A4');
}

private function currentStudent(): Student
{
    $student = Student::with('class')
        ->where('user_id', Auth::user()->id)
        ->orWhere('username', Auth::user()->username)
        ->first();

    if (! $student) {
        throw new HttpException(403, 'Student profile is not linked with this login account.');
    }

    return $student;
}

private function getInvoiceDataForStudent(Student $student): array
{
    $student->loadMissing('class');

    $billNumber = 'STU-'.$student->id.'-'.now()->format('YmdHis');
    $feesData = StudentFee::where('student_id', $student->id)
        ->whereIn('status', ['unpaid', 'partial'])
        ->orderBy('fees_of_month')
        ->get()
        ->filter(fn ($fee) => $fee->balance_amount > 0);

    $feesArray = $feesData->map(fn ($fee) => [
        'id' => $fee->id,
        'month' => $fee->fees_of_month ?: $fee->fees_type,
        'amount' => $fee->balance_amount,
    ])->values()->all();

    $totalAmount = collect($feesArray)->sum('amount');

    return [
        'invoice_no' => $billNumber,
        'business_name' => $student->program_type === 'computer' ? 'YOUTH COMPUTER CLASSES' : 'YOUTH COACHING CENTER',
        'program_type' => $student->program_type,
        'student_name' => trim($student->first_name.' '.$student->last_name),
        'class' => $student->program_type === 'computer' ? ($student->course_name ?? '-') : ($student->class->name ?? '-'),
        'course_duration' => $student->course_duration,
        'fathername' => $student->father_name,
        'contact' => $student->contact_number,
        'fees' => $feesArray,
        'total' => $totalAmount,
        'total_in_words' => ucfirst($this->convertNumberToWords($totalAmount)),
        'invoice_date' => now()->format('d-m-Y'),
    ];
}




private function convertNumberToWords($number)
{
    $hyphen      = '-';
    $dictionary  = [
        0                   => 'zero',
        1                   => 'one',
        2                   => 'two',
        3                   => 'three',
        4                   => 'four',
        5                   => 'five',
        6                   => 'six',
        7                   => 'seven',
        8                   => 'eight',
        9                   => 'nine',
        10                  => 'ten',
        11                  => 'eleven',
        12                  => 'twelve',
        13                  => 'thirteen',
        14                  => 'fourteen',
        15                  => 'fifteen',
        16                  => 'sixteen',
        17                  => 'seventeen',
        18                  => 'eighteen',
        19                  => 'nineteen',
        20                  => 'twenty',
        30                  => 'thirty',
        40                  => 'forty',
        50                  => 'fifty',
        60                  => 'sixty',
        70                  => 'seventy',
        80                  => 'eighty',
        90                  => 'ninety',
        100                 => 'hundred',
        1000                => 'thousand',
        1000000             => 'million',
        1000000000          => 'billion',
    ];

    if ($number < 21) {
        return $dictionary[$number];
    } elseif ($number < 100) {
        $tens = ((int)($number / 10)) * 10;
        $units = $number % 10;
        return $dictionary[$tens] . ($units ? $hyphen . $dictionary[$units] : '');
    } elseif ($number < 1000) {
        $hundreds = (int)($number / 100);
        $remainder = $number % 100;
        return $dictionary[$hundreds] . ' hundred' . ($remainder ? ' ' . $this->convertNumberToWords($remainder) : '');
    } else {
        $baseUnit = pow(1000, floor(log($number, 1000)));
        $numBaseUnits = (int)($number / $baseUnit);
        $remainder = $number % $baseUnit;
        // ✅ Use $this->
        return $this->convertNumberToWords($numBaseUnits) . ' ' . $dictionary[$baseUnit] . ($remainder ? ' ' . $this->convertNumberToWords($remainder) : '');
    }
}


}
