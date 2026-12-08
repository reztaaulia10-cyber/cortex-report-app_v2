<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Employee (Daftar Kehadiran) — CRUD
    Route::get('employees-export/excel', [EmployeeController::class, 'exportExcel'])->name('employees.export.excel');
    Route::resource('employees', EmployeeController::class)->except(['show']);

    // Summary Report (Ring 1 / Ring 2 / Ring 3) — CRUD + Export
    Route::get('reports-export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('reports/{report}/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    Route::resource('reports', ReportController::class);

    // Daftar Login (manajemen akun) — khusus admin
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});
