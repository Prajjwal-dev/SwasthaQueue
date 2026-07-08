<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Patient\PatientController;
use App\Http\Controllers\Patient\DepartmentController;
use App\Http\Controllers\Patient\AppointmentController;
use App\Http\Controllers\Patient\QueueController;
use App\Http\Controllers\Patient\AIPredictionController;
use App\Http\Controllers\Doctor\DoctorController;
use App\Http\Controllers\Doctor\DoctorQueueController;
use App\Http\Controllers\Doctor\StaffCheckinController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DoctorManagementController;
use App\Http\Controllers\Admin\DepartmentManagementController;
use App\Http\Controllers\Admin\AppointmentManagementController;
use App\Http\Controllers\Admin\PatientManagementController;
use App\Http\Controllers\Admin\AIDepartmentController;

// Public routes
Route::get('/', fn() => view('landing'))->name('home');
Route::get('/about', fn() => view('about'))->name('about');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.forgot');
    Route::post('/forgot-password', [AuthController::class, 'requestPasswordOtp'])->name('password.otp.request');
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPasswordWithOtp'])->name('password.otp.reset');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Patient routes (authenticated + patient role)
Route::middleware(['auth', 'patient'])->prefix('patient')->name('patient.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('dashboard');

    // Profile
    Route::get('/profile', [PatientController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [PatientController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/change-password', [PatientController::class, 'changePassword'])->name('profile.change-password');

    // Departments & Doctors
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments');

    Route::get('/departments/{id}/doctors', [DepartmentController::class, 'show'])->name('doctors');

    // Appointments
    Route::get('/book/{doctorId}', [AppointmentController::class, 'create'])->name('book');

    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');

    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments');
    Route::get('/appointments/{id}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{id}/send-receipt', [AppointmentController::class, 'sendReceipt'])->name('appointments.send-receipt');

    Route::post('/appointments/{id}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');

    // AJAX Slots
    Route::get('/slots', [AppointmentController::class, 'getSlots'])->name('slots');

    // Queue Status
    Route::get('/queue/{appointmentId}', [QueueController::class, 'status'])->name('queue.status');

    // Phase 5 — AI smart slot recommendations (AJAX)
    Route::get('/ai/smart-slots', [AIPredictionController::class, 'smartSlots'])->name('ai.slots');
});

// Doctor routes (authenticated + doctor role)
Route::middleware(['auth', 'doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('dashboard');
    Route::post('/toggle-availability', [DoctorController::class, 'toggleAvailability'])->name('toggle');
    Route::get('/schedules', [DoctorController::class, 'schedules'])->name('schedules');
    Route::post('/schedules', [DoctorController::class, 'saveSchedules'])->name('schedules.save');
    Route::get('/appointments', [DoctorController::class, 'appointments'])->name('appointments');
    Route::get('/profile', [DoctorController::class, 'profile'])->name('profile');
    Route::post('/profile', [DoctorController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/change-password', [DoctorController::class, 'changePassword'])->name('profile.change-password');

    // Queue (from Phase 3)
    Route::get('/queue', [DoctorQueueController::class, 'index'])->name('queue');
    Route::post('/queue/{id}/done', [DoctorQueueController::class, 'markDone'])->name('queue.done');
    Route::post('/queue/{id}/noshow', [DoctorQueueController::class, 'markNoShow'])->name('queue.noshow');
});

Route::middleware(['auth', 'doctor'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/scan', [StaffCheckinController::class, 'scan'])->name('scan');
    Route::get('/checkin/{token}', [StaffCheckinController::class, 'show'])->name('checkin.show');
    Route::post('/checkin/{token}', [StaffCheckinController::class, 'mark'])->name('checkin.mark');
});

// Admin routes (authenticated + admin role)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Doctors
    Route::get('/doctors',                [DoctorManagementController::class, 'index'])->name('doctors.index');
    Route::get('/doctors/export',         [DoctorManagementController::class, 'exportCsv'])->name('doctors.export');
    Route::get('/doctors/suggest',        [DoctorManagementController::class, 'suggest'])->name('doctors.suggest');
    Route::get('/doctors/create',         [DoctorManagementController::class, 'create'])->name('doctors.create');
    Route::post('/doctors',               [DoctorManagementController::class, 'store'])->name('doctors.store');
    Route::get('/doctors/{id}/edit',      [DoctorManagementController::class, 'edit'])->name('doctors.edit');
    Route::put('/doctors/{id}',           [DoctorManagementController::class, 'update'])->name('doctors.update');
    Route::post('/doctors/{id}/toggle',   [DoctorManagementController::class, 'toggle'])->name('doctors.toggle');
    Route::get('/doctors/{id}/schedule',  [DoctorManagementController::class, 'schedule'])->name('doctors.schedule');

    // Departments
    Route::get('/departments',            [DepartmentManagementController::class, 'index'])->name('departments.index');
    Route::get('/departments/export',     [DepartmentManagementController::class, 'exportCsv'])->name('departments.export');
    Route::get('/departments/suggest',    [DepartmentManagementController::class, 'suggest'])->name('departments.suggest');
    Route::get('/departments/create',     [DepartmentManagementController::class, 'create'])->name('departments.create');
    Route::post('/departments',           [DepartmentManagementController::class, 'store'])->name('departments.store');
    Route::get('/departments/{id}/edit',  [DepartmentManagementController::class, 'edit'])->name('departments.edit');
    Route::put('/departments/{id}',       [DepartmentManagementController::class, 'update'])->name('departments.update');
    Route::delete('/departments/{id}',    [DepartmentManagementController::class, 'destroy'])->name('departments.destroy');

    // Appointments
    Route::get('/appointments',           [AppointmentManagementController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/export',    [AppointmentManagementController::class, 'exportCsv'])->name('appointments.export');
    Route::get('/appointments/history/export', [AppointmentManagementController::class, 'exportHistoryCsv'])->name('appointments.history.export');
    Route::get('/appointments/{id}',      [AppointmentManagementController::class, 'show'])->name('appointments.show');
    Route::patch('/appointments/{id}/status', [AppointmentManagementController::class, 'updateStatus'])->name('appointments.status');

    // Patients
    Route::get('/patients',               [PatientManagementController::class, 'index'])->name('patients.index');
    Route::get('/patients/export',        [PatientManagementController::class, 'exportCsv'])->name('patients.export');
    Route::get('/patients/suggest',       [PatientManagementController::class, 'suggest'])->name('patients.suggest');
    Route::get('/patients/create',        [PatientManagementController::class, 'create'])->name('patients.create');
    Route::post('/patients',              [PatientManagementController::class, 'store'])->name('patients.store');
    Route::get('/patients/{id}',          [PatientManagementController::class, 'show'])->name('patients.show');
    Route::get('/patients/{id}/edit',     [PatientManagementController::class, 'edit'])->name('patients.edit');
    Route::put('/patients/{id}',          [PatientManagementController::class, 'update'])->name('patients.update');
    Route::delete('/patients/{id}',       [PatientManagementController::class, 'destroy'])->name('patients.destroy');
    Route::post('/patients/{id}/deactivate', [PatientManagementController::class, 'deactivate'])->name('patients.deactivate');

    // AI Department Analysis
    Route::get('/ai/dept-analysis',       [AIDepartmentController::class, 'analyze'])->name('ai.dept');
});
