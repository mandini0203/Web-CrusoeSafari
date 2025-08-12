<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RoleSelectionController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\CustomerProfileController;
use App\Http\Controllers\Staff\StaffDashboardController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingManagementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\GalleryController;

Route::get('/', function () {
    return view('welcome');
});

// Role selection route
Route::get('/role-selection', [RoleSelectionController::class, 'show'])->name('role.selection');

// Override the default register route to handle role-based registration
Route::get('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'create'])->name('register');

// Customer routes - using auth middleware in routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/customer/dashboard', [CustomerDashboardController::class, 'index'])->name('customer.dashboard');
    
    // Customer Profile Routes
    Route::get('/customer/profile/edit', [CustomerProfileController::class, 'edit'])->name('customer.profile.edit');
    Route::patch('/customer/profile', [CustomerProfileController::class, 'updateProfile'])->name('customer.profile.update');
    Route::put('/customer/password', [CustomerProfileController::class, 'updatePassword'])->name('customer.password.update');
    Route::delete('/customer/profile', [CustomerProfileController::class, 'destroy'])->name('customer.profile.destroy');

    // Customer Safari Tours
    Route::get('/customer/safari-tours', [CustomerDashboardController::class, 'safariTours'])->name('customer.safari.tours');
    
});

// Staff routes - using auth middleware in routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/staff/dashboard', [StaffDashboardController::class, 'index'])->name('staff.dashboard');
});

// Unified Package Management Routes - Works for both Staff and Customers
Route::middleware(['auth', 'verified'])->group(function () {
    // Package resource routes - accessible by both staff and customers with different views
    Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
    
    // Staff-only package management routes
    Route::get('/packages/create', [PackageController::class, 'create'])
        ->name('packages.create')
        ->middleware('role:park_staff'); // Only park staff can create
    
    Route::post('/packages', [PackageController::class, 'store'])
        ->name('packages.store')
        ->middleware('role:park_staff'); // Only park staff can store
    
    Route::get('/packages/{package}/edit', [PackageController::class, 'edit'])
        ->name('packages.edit')
        ->middleware('role:park_staff'); // Only park staff can edit
    
    Route::put('/packages/{package}', [PackageController::class, 'update'])
        ->name('packages.update')
        ->middleware('role:park_staff'); // Only park staff can update
    
    Route::delete('/packages/{package}', [PackageController::class, 'destroy'])
        ->name('packages.destroy')
        ->middleware('role:park_staff'); // Only park staff can delete
});

// Default dashboard (fallback)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Booking routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/book/{package}', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/book/{package}', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/booking/{booking}/billing', [BookingController::class, 'billing'])->name('bookings.billing');
    Route::get('/booking/{booking}/payment', [BookingController::class, 'payment'])->name('bookings.payment');
    Route::post('/booking/{booking}/process-payment', [BookingController::class, 'processPayment'])->name('bookings.process-payment');
    Route::get('/booking/{booking}/success', [BookingController::class, 'success'])->name('bookings.success');
});

// Booking Management Routes - Unified for both customers and park staff
Route::middleware(['auth', 'verified'])->group(function () {
    // Main booking management page - accessible by both customers and park staff
    Route::get('/bookings', [BookingManagementController::class, 'index'])->name('bookings.manage');
    
    // Booking details - accessible by booking owner (customer) or package owner (park staff)
    Route::get('/bookings/{booking}', [BookingManagementController::class, 'show'])->name('bookings.show');
    
    // Customer-only routes
    Route::delete('/bookings/{booking}', [BookingManagementController::class, 'destroy'])
        ->name('bookings.cancel')
        ->middleware('role:customer'); // Only customers can cancel their bookings
    
    // Park staff-only routes
    Route::patch('/bookings/{booking}/status', [BookingManagementController::class, 'updateStatus'])
        ->name('bookings.update-status')
        ->middleware('role:park_staff'); // Only park staff can update status
    
    Route::get('/bookings/export/csv', [BookingManagementController::class, 'export'])
        ->name('bookings.export')
        ->middleware('role:park_staff'); // Only park staff can export
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::get('/packages', [AdminDashboardController::class, 'packages'])->name('packages');
    Route::get('/bookings', [AdminDashboardController::class, 'bookings'])->name('bookings');
    
    // User management
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/create-park-staff', [AdminUserController::class, 'createParkStaff'])->name('create-park-staff');
    Route::post('/create-park-staff', [AdminUserController::class, 'storeParkStaff'])->name('store-park-staff');
    Route::delete('/users/{user}/delete-park-staff', [AdminUserController::class, 'deleteParkStaff'])->name('delete-park-staff');
    
    // Gallery management
    Route::get('/gallery', [GalleryController::class, 'adminIndex'])->name('gallery');
    Route::get('/gallery/create', [GalleryController::class, 'create'])->name('gallery.create');
    Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::get('/gallery/{image}/edit', [GalleryController::class, 'edit'])->name('gallery.edit');
    Route::put('/gallery/{image}', [GalleryController::class, 'update'])->name('gallery.update');
    Route::delete('/gallery/{image}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
    Route::patch('/gallery/{image}/toggle-status', [GalleryController::class, 'toggleStatus'])->name('gallery.toggle-status');
    Route::patch('/gallery/{image}/toggle-featured', [GalleryController::class, 'toggleFeatured'])->name('gallery.toggle-featured');
});

// Public gallery route
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
// Remove the test route in production - keeping for now but commented out
/*
Route::post('/test-profile-update', function(Request $request) {
    \Log::info('Test route - Request data:', $request->all());
    dd([
        'all_data' => $request->all(),
        'name' => $request->name,
        'email' => $request->email,
        'method' => $request->method(),
        'headers' => $request->headers->all()
    ]);
})->name('test.profile.update');
*/

require __DIR__.'/auth.php';

