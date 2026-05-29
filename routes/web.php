<?php

use App\Http\Controllers\Admin\TimetableController;
use App\Http\Controllers\Admin\TimeSlotController;
use App\Http\Controllers\Admin\AppNotificationController;
use App\Http\Controllers\Admin\AccountCredentialController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\MailSettingController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\StudentFeeController;
use App\Http\Controllers\Admin\StudentProfileUpdateRequestController;
use App\Http\Controllers\Admin\StatusController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoiceHistoryController;
use App\Http\Controllers\Student\StudentPortalController;
use App\Http\Controllers\StudentQueryController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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

Route::get('/query/coaching', [StudentQueryController::class, 'coachingCreate'])->name('queries.coaching.create');
Route::post('/query/coaching', [StudentQueryController::class, 'coachingStore'])->name('queries.coaching.store');
Route::get('/query/computer', [StudentQueryController::class, 'computerCreate'])->name('queries.computer.create');
Route::post('/query/computer', [StudentQueryController::class, 'computerStore'])->name('queries.computer.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['student.auth'])->prefix('student')->name('student.')->controller(StudentPortalController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/profile', 'profile')->name('profile');
    Route::put('/profile', 'updateProfile')->name('profile.update');
    Route::get('/fees', 'fees')->name('fees');
    Route::get('/attendance', 'attendance')->name('attendance');
    Route::get('/timetable', 'timetable')->name('timetable');
    Route::get('/invoices', 'invoices')->name('invoices');
});

Route::middleware(['student.auth'])->prefix('student')->name('student.')->controller(InvoiceController::class)->group(function () {
    Route::get('/bill', 'studentBill')->name('bill');
    Route::get('/bill/preview', 'studentPreviewBill')->name('bill.preview');
    Route::get('/bill/download', 'studentDownloadBill')->name('bill.download');
});

Route::middleware(['teacher.auth'])->prefix('teacher')->name('teacher.')->controller(TeacherDashboardController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/students', 'students')->name('students');
    Route::get('/timetable', 'timetable')->name('timetable');
    Route::get('/attendance', 'attendance')->name('attendance');
    Route::get('/attendance/mark', 'markAttendance')->name('attendance.mark');
    Route::post('/attendance', 'storeAttendance')->name('attendance.store');
});

/*
|--------------------------------------------------------------------------
| Admin Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['admin.auth'])->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/analysis', [DashboardController::class, 'analysis'])->name('admin.analysis.index');
    Route::get('/student-queries', [StudentQueryController::class, 'index'])->name('student-queries.index');
    Route::patch('/student-queries/{studentQuery}/status', [StudentQueryController::class, 'updateStatus'])->name('student-queries.status');
    Route::get('/profile', [AuthController::class, 'editProfile'])->name('admin.profile.edit');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('admin.profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('admin.profile.password');
    Route::get('/credentials', [AccountCredentialController::class, 'index'])->name('admin.credentials.index');
    Route::patch('/credentials/students/{student}', [AccountCredentialController::class, 'updateStudent'])->name('admin.credentials.students.update');
    Route::patch('/credentials/teachers/{teacher}', [AccountCredentialController::class, 'updateTeacher'])->name('admin.credentials.teachers.update');
    Route::get('/notifications', [AppNotificationController::class, 'index'])->name('notifications.index');
    Route::view('/application-guide', 'admin.guide.index')->name('admin.guide.index');
    Route::get('/maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
    Route::post('/maintenance/optimize-clear', [MaintenanceController::class, 'optimizeClear'])->name('maintenance.optimize-clear');
    Route::post('/maintenance/config-clear', [MaintenanceController::class, 'clearConfig'])->name('maintenance.config-clear');
    Route::post('/maintenance/views-clear', [MaintenanceController::class, 'clearViews'])->name('maintenance.views-clear');
    Route::post('/maintenance/routes-clear', [MaintenanceController::class, 'clearRoutes'])->name('maintenance.routes-clear');
    Route::delete('/maintenance/stored-bills', [MaintenanceController::class, 'deleteStoredBills'])->name('maintenance.delete-stored-bills');
    Route::delete('/maintenance/temp-bills', [MaintenanceController::class, 'deleteTempBills'])->name('maintenance.delete-temp-bills');
    Route::get('/mail-settings', [MailSettingController::class, 'edit'])->name('mail-settings.edit');
    Route::put('/mail-settings', [MailSettingController::class, 'update'])->name('mail-settings.update');
    Route::post('/mail-settings/test', [MailSettingController::class, 'sendTest'])->name('mail-settings.test');
    Route::get('/profile-requests', [StudentProfileUpdateRequestController::class, 'index'])->name('admin.profile-requests.index');
    Route::patch('/profile-requests/{profileRequest}/approve', [StudentProfileUpdateRequestController::class, 'approve'])->name('admin.profile-requests.approve');
    Route::patch('/profile-requests/{profileRequest}/reject', [StudentProfileUpdateRequestController::class, 'reject'])->name('admin.profile-requests.reject');
    Route::get('/classes', [ClassController::class, 'index'])->name('classes.index');
    Route::post('/classes', [ClassController::class, 'store'])->name('classes.store');
    Route::put('/classes/{class}', [ClassController::class, 'update'])->name('classes.update');

    Route::prefix('students')->name('students.')->controller(StudentController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/sibling-report', 'siblingReport')->name('sibling-report');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/import', 'importForm')->name('import.form');
        Route::post('/import', 'import')->name('import');
        Route::get('/export', 'export')->name('export');
        Route::get('/template', 'downloadTemplate')->name('template');
        Route::get('/trash', 'trashIndex')->name('trash.index');
        Route::post('/{id}/restore', 'restore')->name('restore');
        Route::delete('/{id}/trash', 'moveToTrash')->name('trash');
        Route::delete('/{id}/force-delete', 'permanentDelete')->name('forceDelete');
        Route::get('/{id}', 'ShowStudentDetails')->name('show');
        Route::get('/{id}/fees', 'ShowStudentFees')->name('fees');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}', 'update')->name('update');
    });

    Route::prefix('teachers')->name('teachers.')->controller(TeacherController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/trash', 'trashIndex')->name('trash.index');
        Route::post('/{id}/restore', 'restore')->name('restore');
        Route::delete('/{teacher}/trash', 'moveToTrash')->name('trash');
        Route::delete('/{id}/force-delete', 'forceDelete')->name('forceDelete');
        Route::get('/{teacher}', 'show')->name('show');
        Route::get('/{teacher}/edit', 'edit')->name('edit');
        Route::put('/{teacher}', 'update')->name('update');
        Route::post('/{teacher}/salary-payments', 'salaryStore')->name('salary-payments.store');
    });

    Route::prefix('fees')->name('fees.')->controller(StudentFeeController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/bulk', 'showBulkForm')->name('bulk.form');
        Route::post('/bulk', 'bulkFeeStore')->name('bulk.store');
        Route::get('/trash', 'showtrashfees')->name('trash.index');
        Route::post('/{id}/restore', 'restore')->name('restore');
        Route::delete('/{id}/force-delete', 'forceDelete')->name('forceDelete');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');
    });

    Route::get('/students/{student}/fees/create', [StudentFeeController::class, 'create'])->name('fees.create');

    Route::prefix('bills')->name('bills.')->controller(InvoiceController::class)->group(function () {
        Route::get('/{id}/view', fn ($id) => view('admin.invoices.preview', compact('id')))->name('view');
        Route::get('/{id}/preview', 'previewBill')->name('preview');
        Route::get('/{id}/download', 'downloadBill')->name('download');
        Route::get('/{id}/combined-preview', 'previewCombinedBill')->name('combined-preview');
        Route::get('/{id}/combined-download', 'downloadCombinedBill')->name('combined-download');
    });

    Route::prefix('invoices')->name('invoices.')->group(function () {
        Route::get('/students', [InvoiceController::class, 'studentInvoiceList'])->name('students');
        Route::get('/email-student-bills', [InvoiceController::class, 'showEmailBillsForm'])->name('email-student-bills');
        Route::post('/email-student-bills', [InvoiceController::class, 'sendStudentBillEmails'])->name('email-student-bills.send');
        Route::post('/generate-multiple', [InvoiceController::class, 'generateMultipleBills'])->name('generate-multiple');
        Route::get('/preview-multiple', [InvoiceController::class, 'previewMultiple'])->name('preview-multiple');
        Route::post('/download-multiple', [InvoiceController::class, 'downloadMultiple'])->name('download-multiple');
        Route::get('/history', [InvoiceHistoryController::class, 'index'])->name('history');
    });

    Route::prefix('attendance')->name('attendance.')->controller(AttendanceController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/monthly-report', 'monthlyReport')->name('monthly-report');
        Route::get('/mark', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/computer', 'computerIndex')->name('computer.index');
        Route::get('/computer/monthly-report', 'computerMonthlyReport')->name('computer.monthly-report');
        Route::get('/computer/mark', 'computerCreate')->name('computer.create');
        Route::post('/computer', 'computerStore')->name('computer.store');
    });

    Route::prefix('timetables')->name('timetables.')->controller(TimetableController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
    });

    Route::prefix('time-slots')->name('time-slots.')->controller(TimeSlotController::class)->group(function () {
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{timeSlot}/edit', 'edit')->name('edit');
        Route::put('/{timeSlot}', 'update')->name('update');
        Route::delete('/{timeSlot}', 'destroy')->name('destroy');
    });

    Route::prefix('status')->name('status.')->controller(StatusController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::patch('/students/{student}', 'updateStudent')->name('students.update');
        Route::patch('/users/{user}', 'updateUser')->name('users.update');
    });
});
