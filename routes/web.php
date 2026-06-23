<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\InsuranceController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MedicalOrderController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'main'])->name('dashboardController.main');

    Route::resource('users', UserController::class)->except('destroy')->middleware('permission:users.manage');
    Route::resource('roles', RoleController::class)->except('destroy')->middleware('permission:roles.manage');

    Route::resource('branches', BranchController::class)->except('destroy')->middleware('permission:settings.manage');
    Route::post('branches/{branch}/activate', [BranchController::class, 'activate'])->middleware('permission:settings.manage')->name('branches.activate');
    Route::post('branches/{branch}/deactivate', [BranchController::class, 'deactivate'])->middleware('permission:settings.manage')->name('branches.deactivate');

    Route::resource('sections', SectionController::class)->except('destroy')->middleware('permission:settings.manage');
    Route::post('sections/{section}/activate', [SectionController::class, 'activate'])->middleware('permission:settings.manage')->name('sections.activate');
    Route::post('sections/{section}/deactivate', [SectionController::class, 'deactivate'])->middleware('permission:settings.manage')->name('sections.deactivate');

    Route::resource('patients', PatientController::class)->except('destroy')->middleware('permission:patients.manage');
    Route::resource('doctors', DoctorController::class)->except('destroy')->middleware('permission:doctors.manage');
    Route::resource('appointments', AppointmentController::class)->except('destroy')->middleware('permission:appointments.manage');
    Route::resource('visits', VisitController::class)->except('destroy')->middleware('permission:visits.manage');
    Route::get('prescriptions', [PrescriptionController::class, 'index'])->middleware('permission:prescriptions.manage')->name('prescriptions.index');
    Route::get('medical-orders', [MedicalOrderController::class, 'index'])->middleware('permission:medical_orders.manage')->name('medical-orders.index');
    Route::get('pharmacy', [PharmacyController::class, 'index'])->middleware('permission:pharmacy.manage')->name('pharmacy.index');
    Route::get('insurance', [InsuranceController::class, 'index'])->middleware('permission:insurance.manage')->name('insurance.index');
    Route::resource('invoices', InvoiceController::class)->except('destroy')->middleware('permission:invoices.manage');
    Route::resource('payrolls', PayrollController::class)->except('destroy')->middleware('permission:payrolls.manage');
    Route::get('reports', [ReportController::class, 'index'])->middleware('permission:reports.view')->name('reports.index');
    Route::get('audit-logs', [AuditLogController::class, 'index'])->middleware('permission:audit_logs.view')->name('audit-logs.index');
});

require __DIR__.'/auth.php';
