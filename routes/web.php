<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\StudentFeeController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceHistoryController;



/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/who', function () {
    if (Auth::check()) {
        return Auth::user();
    }

    return 'Not logged in';
});

Route::get('/', function () {
    return view('Frontend.home');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['admin.auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Students
    Route::get('/dashboard/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/dashboard/students/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('/dashboard/students', [StudentController::class, 'store'])->name('students.store');
    Route::get('/dashboard/student/{id}', [StudentController::class, 'ShowStudentDetails'])->name('student.details');
    Route::get('/dashboard/student/{id}/fees', [StudentController::class, 'ShowStudentFees'])->name('student.fees');
    Route::get('/dashboard/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');

    // Trash Students
    Route::delete('/dashboard/students/trash/{id}', [StudentController::class, 'moveToTrash'])->name('student.trash');
    Route::delete('/dashboard/students/permanent/{id}', [StudentController::class, 'permanentDelete'])->name('student.delete');
    Route::post('/dashboard/students/restore/{id}', [StudentController::class, 'restore'])->name('student.restore');
    Route::get('/dashboard/students/trash', [StudentController::class, 'trashIndex'])->name('students.trash.show');

    Route::post('/students/restore/{id}', [StudentController::class, 'restore'])->name('students.restore');
    Route::delete('/students/force-delete/{id}', [StudentController::class, 'permanentDelete'])->name('students.forceDelete');

    // Fees
    Route::get('/dashboard/students/fees', [StudentFeeController::class, 'index'])->name('fees.show');
    Route::get('/dashboard/students/{student}/fees/create', [StudentFeeController::class, 'create'])->name('fees.create');
    Route::post('/dashboard/students/fees', [StudentFeeController::class, 'store'])->name('fees.store');
    Route::delete('/dashboard/student-fee/{id}', [StudentFeeController::class, 'destroy'])->name('fee.destroy');
    Route::get('/dashboard/students/{id}/fees/edit', [StudentFeeController::class, 'edit'])->name('fees.edit');
    Route::put('/fees/{id}', [StudentFeeController::class, 'update'])->name('fees.update');

    // Bulk Fees
    Route::get('/dashboard/students/fees/bulk', [StudentFeeController::class, 'showBulkForm'])->name('fees.bulk.form');
    Route::post('/dashboard/students/fees/bulk-store', [StudentFeeController::class, 'bulkFeeStore'])->name('fees.bulk.store');

    // Trash Fees
    Route::get('/dashboard/students/fees/trash', [StudentFeeController::class, 'showtrashfees'])->name('trashfee.show');
    Route::post('/dashboard/student-fee/restore/{id}', [StudentFeeController::class, 'restore'])->name('trashfee.restore');
    Route::delete('/dashboard/student-fee/force-delete/{id}', [StudentFeeController::class, 'forceDelete'])->name('trashfee.forceDelete');

Route::get('/bill/preview/{id}', [InvoiceController::class, 'previewBill'])->name('bill.preview');
Route::get('/bill/download/{id}', [InvoiceController::class, 'downloadBill'])->name('bill.download');

Route::get('/bill/view/{id}', function($id){
    return view('bills.preview', compact('id'));
})->name('bill.view');




    Route::get('/dashboard/invoices/students', [InvoiceController::class, 'studentInvoiceList'])->name('invoice.students');
    Route::post('/dashboard/invoices/generate-multiple', [InvoiceController::class, 'generateMultipleBills'])->name('invoice.generate.multiple');
    Route::get('/dashboard/invoices/preview-multiple', [InvoiceController::class, 'previewMultiple'])->name('invoice.preview.multiple');
    Route::post('/dashboard/invoices/download-multiple', [InvoiceController::class, 'downloadMultiple'])->name('invoice.download.multiple');


    Route::get('dashboard/invoice-history', [InvoiceHistoryController::class, 'index'])
        ->name('invoice.history');


    
});
