<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminDoctor\ReservationController as AdminDoctorReservation;
use App\Http\Controllers\AdminDoctor\PatientController as AdminDoctorPatient;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');


// Route Super Admin
Route::middleware(['auth', 'checkrole:superadmin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
});

// Route Admin Doctor
Route::middleware(['auth', 'checkrole:admindoctor'])->group(function () {
    Route::get('/admin_doctor/reservations', [ReservationController::class, 'index'])->name('admin_doctor.reservations');
});



Route::prefix('admin_doctor')->name('admin_doctor.')->group(function () {
    Route::get('/reservations', [AdminDoctorReservation::class, 'index'])->name('reservations.index');
    Route::get('/patients', [AdminDoctorPatient::class, 'index'])->name('patients.index');
    Route::get('/patients/create', [AdminDoctorPatient::class, 'create'])->name('patients.create');
    Route::post('/patients', [AdminDoctorPatient::class, 'store'])->name('patients.store');
    Route::get('/patients/{patient}/edit', [AdminDoctorPatient::class, 'edit'])->name('patients.edit');
    Route::put('/patients/{patient}', [AdminDoctorPatient::class, 'update'])->name('patients.update');
    Route::get('/patients/{patient}', [AdminDoctorPatient::class, 'show'])->name('patients.show');
    Route::get('/patients/{patient}/print', [AdminDoctorPatient::class, 'print'])->name('patients.print');
    Route::delete('/patients/{patient}', [AdminDoctorPatient::class, 'destroy'])->name('patients.destroy');

    // Index - daftar semua reservasi
    Route::get('/reservations', [AdminDoctorReservation::class, 'index'])->name('reservations.index');
    // Form tambah reservasi
    Route::get('/reservations/create', [AdminDoctorReservation::class, 'create'])->name('reservations.create');
    // Proses simpan reservasi baru
    Route::post('/reservations', [AdminDoctorReservation::class, 'store'])->name('reservations.store');
    // Form edit reservasi
    Route::get('/reservations/{id}/edit', [AdminDoctorReservation::class, 'edit'])->name('reservations.edit');
    // Proses update reservasi
    Route::put('/reservations/{id}', [AdminDoctorReservation::class, 'update'])->name('reservations.update');
    // Hapus reservasi
    Route::delete('/reservations/{id}', [AdminDoctorReservation::class, 'destroy'])->name('reservations.destroy');
    // Konfirmasi reservasi (check-in)
    Route::put('reservations/{reservation}/check', [AdminDoctorReservation::class, 'check'])->name('reservations.check');
});


Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');



Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
    Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
    Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule.index');
    Route::get('/services', [App\Http\Controllers\Admin\ServiceController::class, 'index'])->name('services.index');
    // Tambah route lainnya seperti store, update, delete, dst.
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');


    Route::get('schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('schedules/create', [ScheduleController::class, 'create'])->name('schedules.create');
    Route::post('schedules/store', [ScheduleController::class, 'store'])->name('schedules.store');
    Route::get('schedules/{id}', [ScheduleController::class, 'show'])->name('schedules.show');
    Route::get('schedules/{id}/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
    Route::put('schedules/{id}/update', [ScheduleController::class, 'update'])->name('schedules.update');
    Route::delete('schedules/{id}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');

    // Dokter
    Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
    Route::get('/doctors/create', [DoctorController::class, 'create'])->name('doctors.create');
    Route::post('/doctors/store', [DoctorController::class, 'store'])->name('doctors.store');
    Route::get('/doctors/{id}/edit', [DoctorController::class, 'edit'])->name('doctors.edit');
    Route::put('/doctors/{id}/update', [DoctorController::class, 'update'])->name('doctors.update');
    Route::delete('/doctors/{id}/delete', [DoctorController::class, 'destroy'])->name('doctors.delete');
    Route::get('/doctors/{id}/show', [DoctorController::class, 'show'])->name('doctors.show');
    Route::get('/doctors/{id}/schedule', [DoctorController::class, 'schedule'])->name('doctors.schedule');
    Route::put('/doctors/{id}/schedule/update', [DoctorController::class, 'updateSchedule'])->name('doctors.schedule.update');

    // Halaman jadwal praktik
    Route::get('/doctors/{id}/schedule', [DoctorController::class, 'schedule'])->name('doctors.schedule');

    // Jadwal dokter
    Route::get('doctors/{id}/schedule', [DoctorController::class, 'schedule'])->name('doctors.schedule');
    Route::post('doctors/{id}/schedule/update', [DoctorController::class, 'updateSchedule'])->name('doctors.schedule.update');


    Route::get('/', [ScheduleController::class, 'index'])->name('index'); // Tampil list + filter
    Route::post('/store', [ScheduleController::class, 'store'])->name('store'); // Simpan data baru
    Route::get('/edit/{id}', [ScheduleController::class, 'edit'])->name('edit'); // Tampil form edit
    Route::put('/update/{id}', [ScheduleController::class, 'update'])->name('update'); // Update data
    Route::delete('/destroy/{id}', [ScheduleController::class, 'destroy'])->name('destroy'); // Hapus data
    Route::put('/toggle/{id}', [ScheduleController::class, 'toggle'])->name('toggle'); // Aktif/nonaktifkan

    // Index - daftar semua reservasi
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    // Form tambah reservasi
    Route::get('/reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
    // Proses simpan reservasi baru
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    // Form edit reservasi
    Route::get('/reservations/{id}/edit', [ReservationController::class, 'edit'])->name('reservations.edit');
    // Proses update reservasi
    Route::put('/reservations/{id}', [ReservationController::class, 'update'])->name('reservations.update');
    // Hapus reservasi
    Route::delete('/reservations/{id}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
    // Konfirmasi reservasi (check-in)
    Route::put('reservations/{reservation}/check', [ReservationController::class, 'check'])->name('reservations.check');
    // di dalam Route::prefix('admin')->name('admin.')->group(function () { ... })
Route::get('reservations/{id}/send-reminder', [App\Http\Controllers\Admin\ReservationController::class, 'sendReminder'])
    ->name('reservations.sendReminder');


    // Route untuk layanan/poliklinik 
    Route::resource('services', ServiceController::class);

    Route::get('patients', [PatientController::class, 'index'])->name('patients.index');
    Route::get('patients/create', [PatientController::class, 'create'])->name('patients.create');
    Route::post('patients', [PatientController::class, 'store'])->name('patients.store');
    Route::get('patients/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
    Route::put('patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
    Route::get('patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
    Route::get('patients/{patient}/print', [PatientController::class, 'print'])->name('patients.print');
    Route::delete('patients/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('reports/export-pdf', [ReportController::class, 'exportPDF'])->name('reports.export.pdf');

    Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/update-general', [App\Http\Controllers\Admin\SettingController::class, 'updateGeneral'])->name('settings.updateGeneral');
    Route::post('/settings/update-system', [App\Http\Controllers\Admin\SettingController::class, 'updateSystem'])->name('settings.updateSystem');
    Route::post('/settings/update-notification', [App\Http\Controllers\Admin\SettingController::class, 'updateNotification'])->name('settings.updateNotification');
});

/// User Routes
Route::prefix('user')->name('user.')->group(function () {
    Route::get('/', [UserController::class, 'home'])->name('home');
    Route::get('/services', [UserController::class, 'services'])->name('services');
    Route::get('/schedules', [UserController::class, 'schedules'])->name('schedules');
    Route::get('/reservasi/berhasil', [UserController::class, 'reservationSuccess'])->name('reservation.success');


    // Reservations
    Route::prefix('reservations')->name('reservations.')->group(function () {
        Route::get('/create', [UserController::class, 'createReservation'])->name('create');
        Route::post('/store', [UserController::class, 'storeReservation'])->name('store');
        Route::get('/check', [UserController::class, 'checkReservation'])->name('check');
        Route::post('/status', [UserController::class, 'getReservationStatus'])->name('status');
        Route::get('/success/{code}', [UserController::class, 'reservationSuccess'])->name('success');
        Route::post('/cancel/{code}', [UserController::class, 'cancelReservation'])->name('cancel');
    });

    // AJAX Routes
    Route::get('/get-schedules-by-service/{serviceId}', [UserController::class, 'getSchedulesByService']);
    Route::get('/get-schedule-info/{scheduleId}', [UserController::class, 'getScheduleInfo']);
});



// Root redirect to user home
Route::get('/', function () {
    return redirect()->route('user.home');
});
