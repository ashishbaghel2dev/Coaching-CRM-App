<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\LaravelPdf\Facades\Pdf;
use Spatie\Browsershot\Browsershot;
use App\Models\ClassModel;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\StudentBill;
// use App\Models\Invoice;


class InvoiceController
{


public function previewBill($id)
{
    $invoice = $this->getInvoiceData($id);

    return Pdf::view('bills.invoice', [
        'invoice' => $invoice
    ])
    ->format('A4')
    ->name('Bill-'.$invoice['invoice_no'].'.pdf')
    ->inline(); // Preview
}

public function downloadBill($id)
{
    $invoice = $this->getInvoiceData($id);

    // Mark fees as paid after download
    StudentFee::where('student_id', $id)
        ->where('status', 'unpaid')
        ->update(['status' => 'paid']);

    return Pdf::view('bills.invoice', [
        'invoice' => $invoice
    ])
    ->format('A4')
    ->name('Bill-'.$invoice['invoice_no'].'.pdf')
    ->download(); // Download
}

private function getInvoiceData($id)
{
    $student = Student::with('class')->findOrFail($id);

    // Get last invoice number from DB
    // $lastInvoice = \DB::table('invoices')->max('invoice_no');
     $lastInvoice = 0;
    $billNumber = $lastInvoice ? $lastInvoice + 1 : 1;

    // Unpaid fees
    $feesData = StudentFee::where('student_id', $student->id)
                ->where('status', 'unpaid')
                ->get();

    $feesArray = [];
    foreach ($feesData as $fee) {
        $feesArray[] = [
            'month' => $fee->fees_of_month,
            'amount' => $fee->amount,
        ];
    }

    $totalAmount = collect($feesArray)->sum('amount');
    $amountInWords = ucfirst($this->convertNumberToWords($totalAmount));

    // // Save invoice record
    // \DB::table('invoices')->insert([
    //     'invoice_no' => $billNumber,
    //     'student_id' => $student->id,
    //     'total_amount' => $totalAmount,
    //     'created_at' => now(),
    //     'updated_at' => now(),
    // ]);

    return [
        'invoice_no' => $billNumber,
        'student_name' => $student->first_name . " " . $student->last_name,
        'class' => $student->class->name,
        'fathername' => $student->father_name,
        'contact' => $student->contact_number,
        'fees' => $feesArray,
        'total' => $totalAmount,
        'total_in_words' => $amountInWords,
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
