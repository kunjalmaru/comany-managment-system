<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CompanyController;

// Authentication Routes (Login only, Registration and Password Reset disabled)
Auth::routes([
    'register' => false, // Disable registration
    'verify' => false,   // Disable email verification
    'reset' => false,     // Disable password reset
]);

// Protected Admin Routes
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/dashboard', function () {
        $companyCount = \App\Models\Company::count();
        $employeeCount = \App\Models\Employee::count();
        return view('dashboard', compact('companyCount', 'employeeCount')); 
    })->name('dashboard');
    
    // Companies Routes
    Route::resource('companies', CompanyController::class);
    
    // Employees Routes
    Route::resource('employees', App\Http\Controllers\EmployeeController::class);
});

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});
