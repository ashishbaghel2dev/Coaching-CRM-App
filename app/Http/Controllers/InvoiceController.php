<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\LaravelPdf\Facades\Pdf;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\StudentBill;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\HttpException;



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

public function previewMultiple()
{
    $files = session('files');

    if (!$files) {
        return redirect()->back()->with('error', 'No files found');
    }

    return view('admin.invoices.preview-multiple', compact('files'));
}



public function generateMultipleBills(Request $request)
{
    $studentIds = $request->students;

    if (!$studentIds) {
        return back()->with('error', 'No students selected');
    }

    // Create bills directory if not exists
    if (!\Storage::disk('public')->exists('bills')) {
        \Storage::disk('public')->makeDirectory('bills');
    }

    $generatedFiles = [];

    foreach ($studentIds as $id) {
        $invoice = $this->getInvoiceData($id, true);

        $fileName = 'Bill-'.$invoice['invoice_no'].'.pdf';

        $this->invoicePdf($invoice)
        ->disk('public')
        ->save('bills/'.$fileName);

        $generatedFiles[] = $fileName;
    }

    return redirect()->route('invoices.preview-multiple')
        ->with('files', $generatedFiles);
}

public function downloadMultiple(Request $request)
{
    $files = $request->input('files');

    if (!$files) {
        return back()->with('error', 'No files selected');
    }

    $zipFileName = 'All_Bills_'.time().'.zip';
    $zipPath = storage_path('app/public/bills/'.$zipFileName);

    $zip = new \ZipArchive;

    if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {

        foreach ($files as $file) {
            $filePath = storage_path('app/public/bills/'.$file);

            if (file_exists($filePath)) {
                $zip->addFile($filePath, $file);
            }
        }

        $zip->close();


    } else {
        return back()->with('error', 'Could not create ZIP file');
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
