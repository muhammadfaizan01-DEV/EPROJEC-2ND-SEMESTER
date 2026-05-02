<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
// Placeholder controllers for routes
use App\Http\Controllers\LawyerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\AdminController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/lawyers', [LawyerController::class, 'index'])->name('lawyers.index');
Route::get('/lawyers/{id}', [LawyerController::class, 'show'])->name('lawyers.show');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('lawyer')->name('lawyer.')->group(function () {
    Route::get('/register', [AuthController::class, 'lawyerRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'lawyerRegister']);
    Route::get('/login', [AuthController::class, 'lawyerLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'lawyerLogin']);
    Route::post('/logout', [AuthController::class, 'lawyerLogout'])->name('logout');
    
    Route::middleware('auth:lawyer')->group(function () {
        Route::get('/dashboard', [LawyerController::class, 'dashboard'])->name('dashboard');
        Route::get('/appointments', [LawyerController::class, 'appointments'])->name('appointments');
        Route::get('/schedule', [LawyerController::class, 'schedule'])->name('schedule');
        Route::post('/appointment/{id}/update', [LawyerController::class, 'updateAppointment'])->name('appointment.update');
        Route::post('/appointment/{id}/status-ajax', [LawyerController::class, 'updateAppointmentStatus'])->name('appointment.update.ajax');
        
        Route::get('/availability', [LawyerController::class, 'editAvailability'])->name('availability.edit');
        Route::post('/availability', [LawyerController::class, 'updateAvailability'])->name('availability.update');
        
        Route::get('/profile', [LawyerController::class, 'editProfile'])->name('profile.edit');
        Route::post('/profile', [LawyerController::class, 'updateProfile'])->name('profile.update');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/my-appointments', [AuthController::class, 'myAppointments'])->name('customer.appointments');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Lawyers
    Route::get('/lawyers', [AdminController::class, 'lawyers'])->name('lawyers.index');
    Route::post('/lawyers/{id}/approve', [AdminController::class, 'approveLawyer'])->name('lawyers.approve');
    Route::post('/lawyers/{id}/reject', [AdminController::class, 'rejectLawyer'])->name('lawyers.reject');
    Route::delete('/lawyers/{id}', [AdminController::class, 'deleteLawyer'])->name('lawyers.delete');

    // Customers
    Route::get('/customers', [AdminController::class, 'customers'])->name('customers.index');

    // Appointments
    Route::get('/appointments', [AdminController::class, 'appointments'])->name('appointments.index');
    Route::post('/appointments/{id}/status', [AdminController::class, 'updateAppointment'])->name('appointments.status');

    // Messages
    Route::get('/messages', [AdminController::class, 'messages'])->name('messages.index');

    // Services
    Route::get('/services', [AdminController::class, 'services'])->name('services.index');
    Route::post('/services', [AdminController::class, 'storeService'])->name('services.store');
    Route::post('/services/{id}/toggle', [AdminController::class, 'toggleService'])->name('services.toggle');
    Route::delete('/services/{id}', [AdminController::class, 'deleteService'])->name('services.delete');
});
