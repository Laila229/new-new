<?php

use App\Http\Controllers\Company\CompanyDashboardController;
use App\Http\Controllers\Company\EmployeeController as CompanyEmployeeController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuperAdmin\CompanyController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authenticated User Dashboard (عادي)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Super Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'super_admin'])
    ->prefix('super-admin')
    ->name('super_admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        
        Route::get('companies', [CompanyController::class, 'index'])->name('companies.index');
        Route::get('companies/create', [CompanyController::class, 'create'])->name('companies.create');
        Route::post('companies', [CompanyController::class, 'store'])->name('companies.store');
        Route::get('companies/{company}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
        Route::patch('companies/{company}', [CompanyController::class, 'update'])->name('companies.update');

        // Toggle status
        Route::patch('companies/{company}/toggle', [CompanyController::class, 'toggleStatus'])
            ->name('companies.toggle');
    });

Route::middleware(['auth', 'company_admin'])
    ->prefix('company')
    ->name('company.')
    ->group(function () {
        Route::get('/dashboard', [CompanyDashboardController::class, 'index'])->name('dashboard');

        Route::get('employees', [CompanyEmployeeController::class, 'index'])->name('employees.index');
        Route::get('employees/create', [CompanyEmployeeController::class, 'create'])->name('employees.create');
        Route::post('employees', [CompanyEmployeeController::class, 'store'])->name('employees.store');
        Route::get('cemployees/{employee}/edit', [CompanyEmployeeController::class, 'edit'])->name('employees.edit');
        Route::patch('employees/{employee}/toggle', [CompanyEmployeeController::class, 'toggleStatus'])->name('employees.toggle');

        Route::resource('employees', CompanyEmployeeController::class)->except(['show']);
        
    });

    Route::middleware(['auth','employee'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function(){
        Route::get('/dashboard', [EmployeeDashboardController::class,'index'])->name('dashboard');
        Route::resource('invoices', EmployeeInvoiceController::class);
    });




require __DIR__.'/auth.php';
