<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InquiryController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/inquiry', [InquiryController::class, 'showForm'])->name('inquiry.form');
Route::post('/inquiry/submit', [InquiryController::class, 'submit'])->name('inquiry.submit');

// Admin authentication routes
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin routes
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/inquiries', [AdminController::class, 'inquiries'])->name('admin.inquiries');
Route::post('/admin/inquiries/update/{id}', [AdminController::class, 'updateInquiry'])->name('admin.inquiries.update');
Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');