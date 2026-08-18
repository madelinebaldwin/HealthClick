<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PatientDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/doctors', [HomeController::class, 'index'])->defaults('section', 'doctors')->name('home.doctors');
Route::get('/services', [HomeController::class, 'index'])->defaults('section', 'services')->name('home.services');
Route::get('/about-us', [HomeController::class, 'index'])->defaults('section', 'about')->name('home.about');
Route::get('/faq', [HomeController::class, 'index'])->defaults('section', 'faq')->name('home.faq');
Route::get('/announcements', [HomeController::class, 'index'])->defaults('section', 'announcements')->name('home.announcements');
Route::get('/contact-us', [HomeController::class, 'index'])->defaults('section', 'contact')->name('home.contact');

require __DIR__ . '/auth.php';

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->dashboardRoute());
    })->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
            ->name('admin.dashboard');
        Route::get('/admin/dashboard/analytics', [DashboardController::class, 'admin'])->defaults('section', 'analytics')->name('admin.analytics');
        Route::get('/admin/dashboard/doctor-availability', [DashboardController::class, 'admin'])->defaults('section', 'doctor-availability')->name('admin.doctor-availability');
        Route::get('/admin/dashboard/appointments', [DashboardController::class, 'admin'])->defaults('section', 'appointments')->name('admin.appointments');
        Route::get('/admin/dashboard/users', [DashboardController::class, 'admin'])->defaults('section', 'users')->name('admin.user-records');

        Route::get('/admin/activity-logs', [DashboardController::class, 'activityLogs'])
            ->name('admin.activity-logs');

        Route::post('/admin/users', [AdminUserController::class, 'store'])
            ->name('admin.users.store');

        Route::patch('/admin/users/{user}', [AdminUserController::class, 'update'])
            ->name('admin.users.update');

        Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])
            ->name('admin.users.destroy');
    });

    Route::middleware('role:doctor')->group(function () {
        Route::get('/dashboard/doctor', [DoctorDashboardController::class, 'index'])
            ->name('doctor.dashboard');
        Route::get('/dashboard/doctor/today', [DoctorDashboardController::class, 'index'])->defaults('section', 'today')->name('doctor.today');
        Route::get('/dashboard/doctor/schedule', [DoctorDashboardController::class, 'index'])->defaults('section', 'schedule')->name('doctor.schedule');
        Route::get('/dashboard/doctor/upcoming', [DoctorDashboardController::class, 'index'])->defaults('section', 'upcoming')->name('doctor.upcoming');

        Route::get('/doctor/appointment/{appointment}', [DoctorDashboardController::class, 'showAppointment'])
            ->name('doctor.appointment.show');

        Route::patch('/doctor/appointment/{appointment}/complete', [DoctorDashboardController::class, 'completeAppointment'])
            ->name('doctor.appointment.complete');

        Route::patch('/doctor/schedule-slots', [DoctorDashboardController::class, 'updateScheduleSlots'])
            ->name('doctor.schedule-slots.update');

        Route::patch('/doctor/appointments/{appointment}/status', [DoctorDashboardController::class, 'updateAppointmentStatus'])
            ->name('doctor.appointments.status.update');
    });

    Route::middleware('role:staff')->group(function () {
        Route::get('/dashboard/staff', [StaffDashboardController::class, 'index'])
            ->name('staff.dashboard');
        Route::get('/dashboard/staff/daily', [StaffDashboardController::class, 'index'])->defaults('section', 'daily')->name('staff.daily');
        Route::get('/dashboard/staff/appointments', [StaffDashboardController::class, 'index'])->defaults('section', 'appointments')->name('staff.appointments');

        Route::patch('/staff/appointments/{appointment}/status', [StaffDashboardController::class, 'updateAppointmentStatus'])
            ->name('staff.appointments.status.update');
    });

    Route::middleware('role:patient')->group(function () {
        Route::get('/dashboard/patient', [PatientDashboardController::class, 'index'])
            ->name('patient.dashboard');
        Route::get('/dashboard/patient/reminders', [PatientDashboardController::class, 'index'])->defaults('section', 'reminders')->name('patient.reminders');
        Route::get('/dashboard/patient/appointments', [PatientDashboardController::class, 'index'])->defaults('section', 'appointments')->name('patient.appointments');

        Route::get('/appointments/create', [AppointmentController::class, 'step1'])
            ->name('appointments.create');

        Route::get('/appointments/step1', [AppointmentController::class, 'step1'])
            ->name('appointments.step1');
        Route::post('/appointments/step1', [AppointmentController::class, 'storeStep1'])
            ->name('appointments.step1.store');

        Route::get('/appointments/step2', [AppointmentController::class, 'step2'])
            ->name('appointments.step2');
        Route::post('/appointments/step2', [AppointmentController::class, 'storeStep2'])
            ->name('appointments.step2.store');

        Route::get('/appointments/step3', [AppointmentController::class, 'step3'])
            ->name('appointments.step3');
        Route::post('/appointments/step3', [AppointmentController::class, 'storeStep3'])
            ->name('appointments.step3.store');

        Route::get('/appointments/step4', [AppointmentController::class, 'step4'])
            ->name('appointments.step4');
        Route::post('/appointments/step4', [AppointmentController::class, 'storeStep4'])
            ->name('appointments.step4.store');

        Route::get('/appointments/step5', [AppointmentController::class, 'step5'])
            ->name('appointments.step5');
        Route::post('/appointments/confirm', [AppointmentController::class, 'confirm'])
            ->name('appointments.confirm');

        Route::get('/appointments/success/{appointment}', [AppointmentController::class, 'success'])
            ->name('appointments.success');

        Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])
            ->name('appointments.cancel');

        Route::get('/appointments/{appointment}/reschedule-times', [AppointmentController::class, 'rescheduleTimes'])
            ->name('appointments.reschedule-times');

        Route::patch('/appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule'])
            ->name('appointments.reschedule');
    });

});
