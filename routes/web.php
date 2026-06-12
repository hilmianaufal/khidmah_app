<?php
use App\Http\Controllers\ArrearsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeeTypeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\ReminderSettingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth','role:admin'])->group(function () {
    Route::resource('users', UserController::class);
});

/*
|--------------------------------------------------------------------------
| Admin + Bendahara
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,bendahara'])->group(function () {
    Route::resource('students', StudentController::class);
    Route::resource('fee-types', FeeTypeController::class);
    Route::resource('payments', PaymentController::class);

    Route::get('/payments/{payment}/receipt/pdf', [PaymentController::class, 'receiptPdf'])
        ->name('payments.receipt.pdf');

    Route::get('/payments/{payment}/receipt/whatsapp', [PaymentController::class, 'sendReceiptWhatsapp'])
        ->name('payments.receipt.whatsapp');

    Route::get('/reminders', [ReminderController::class, 'index'])->name('reminders.index');
    Route::get('/reminders/{payment}/send', [ReminderController::class, 'send'])->name('reminders.send');

    Route::resource('reminder-settings', ReminderSettingController::class);
});

/*
|--------------------------------------------------------------------------
| Admin + Bendahara + Pimpinan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,bendahara,pimpinan'])->group(function () {
    Route::get('/arrears', [ArrearsController::class, 'index'])->name('arrears.index');

    Route::get('/reminder-logs', [ReminderController::class, 'logs'])->name('reminders.logs');

    Route::get('/reports/payments', [ReportController::class, 'payments'])
        ->name('reports.payments');

    Route::get('/reports/payments/pdf', [ReportController::class, 'paymentsPdf'])
        ->name('reports.payments.pdf');

    Route::get('/reports/payments/excel', [ReportController::class, 'paymentsExcel'])
        ->name('reports.payments.excel');

    Route::get('/students-import', [StudentController::class, 'importForm'])
    ->name('students.import.form');

Route::post('/students-import', [StudentController::class, 'import'])
        ->name('students.import');
        Route::get('/students-import-template', [StudentController::class, 'downloadTemplate'])
    ->name('students.import.template');
});

require __DIR__.'/auth.php';
